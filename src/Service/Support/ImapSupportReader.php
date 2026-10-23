<?php

namespace App\Service\Support;

use App\Entity\SupportMessage;
use App\Entity\SupportTicket;
use App\Enum\SupportMessageDirection;
use App\Enum\SupportMessageStatus;
use App\Repository\CustomerRepository;
use App\Repository\SupportMessageRepository;
use Carbon\Carbon;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Webklex\PHPIMAP\ClientManager;
use Webklex\PHPIMAP\Message;

/**
 * Liest eingehende Support-Mails per IMAP aus dem EIGENEN Support-Postfach
 * (getrennt vom Vertriebs-Postfach; rein lesend, Mails bleiben auf dem Server).
 * Aus jeder neuen Mail entsteht eine Ticket-Nachricht; Antworten auf frühere
 * Support-Mails werden über In-Reply-To dem bestehenden Ticket zugeordnet.
 */
final class ImapSupportReader
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly SupportMessageRepository $messages,
        private readonly CustomerRepository $customers,
        #[Autowire('%env(SUPPORT_IMAP_HOST)%')] private readonly string $host,
        #[Autowire('%env(int:SUPPORT_IMAP_PORT)%')] private readonly int $port,
        #[Autowire('%env(SUPPORT_IMAP_ENCRYPTION)%')] private readonly string $encryption,
        #[Autowire('%env(SUPPORT_IMAP_USERNAME)%')] private readonly string $username,
        #[Autowire('%env(SUPPORT_IMAP_PASSWORD)%')] private readonly string $password,
        #[Autowire('%env(bool:SUPPORT_IMAP_VALIDATE_CERT)%')] private readonly bool $validateCert,
        #[Autowire('%app.support_mail_from%')] private readonly string $ownAddress,
        #[Autowire('%app.support_default_assignee%')] private readonly string $defaultAssignee,
    ) {
    }

    public function isConfigured(): bool
    {
        return '' !== trim($this->host) && '' !== trim($this->username) && '' !== trim($this->ownAddress);
    }

    /**
     * @return list<SupportMessage> neu importierte, bereits gespeicherte Nachrichten
     */
    public function fetchNew(int $days = 14): array
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('Das Support-Postfach ist nicht konfiguriert (SUPPORT_IMAP_HOST / SUPPORT_IMAP_USERNAME / SUPPORT_MAIL_FROM_ADDRESS in .env.local setzen).');
        }

        $client = (new ClientManager())->make([
            'host' => $this->host,
            'port' => $this->port,
            'encryption' => 'none' === $this->encryption ? false : $this->encryption,
            'validate_cert' => $this->validateCert,
            'username' => $this->username,
            'password' => $this->password,
            'protocol' => 'imap',
        ]);

        $created = [];
        $seen = [];
        try {
            $client->connect();
            $folder = $client->getFolderByPath('INBOX');
            $messages = $folder->query()
                ->since(Carbon::now()->subDays($days))
                ->leaveUnread()
                ->get();

            foreach ($messages as $message) {
                $entity = $this->toEntity($message, $seen);
                if ($entity) {
                    $this->em->persist($entity);
                    $created[] = $entity;
                }
            }
            $this->em->flush();
        } finally {
            try {
                $client->disconnect();
            } catch (\Throwable) {
            }
        }

        return $created;
    }

    /** @param array<string, true> $seen */
    private function toEntity(Message $message, array &$seen): ?SupportMessage
    {
        $from = $message->getFrom()->first();
        $fromMail = mb_strtolower(trim((string) ($from->mail ?? '')));
        if ('' === $fromMail || 0 === strcasecmp($fromMail, $this->ownAddress)) {
            return null;
        }

        $subject = trim((string) $message->getSubject()) ?: '(ohne Betreff)';
        $id = trim((string) $message->getMessageId(), "<> \t\r\n");
        if ('' === $id) {
            $id = 'noid-'.sha1($fromMail.$subject.(string) $message->getDate());
        }
        if (isset($seen[$id]) || $this->messages->existsMessageId($id)) {
            return null;
        }
        $seen[$id] = true;

        $body = trim((string) $message->getTextBody());
        if ('' === $body) {
            $body = trim(html_entity_decode(strip_tags((string) $message->getHTMLBody()), \ENT_QUOTES | \ENT_HTML5, 'UTF-8'));
        }

        $dateAttr = $message->getDate()->first();
        $received = $dateAttr instanceof \DateTimeInterface ? \DateTimeImmutable::createFromInterface($dateAttr) : new \DateTimeImmutable();
        $inReplyTo = trim((string) $message->getInReplyTo(), "<> \t\r\n") ?: null;

        // Antwort auf eine frühere Support-Mail? -> dem bestehenden Ticket zuordnen
        $ticket = null;
        if ($inReplyTo) {
            $parent = $this->messages->findOneBy(['messageId' => $inReplyTo]);
            $ticket = $parent?->ticket;
        }
        if (!$ticket) {
            $ticket = new SupportTicket();
            $ticket->subject = mb_substr($subject, 0, 500);
            $ticket->requesterEmail = mb_substr($fromMail, 0, 255);
            $ticket->requesterName = mb_substr(trim((string) ($from->personal ?? '')), 0, 255) ?: null;
            $ticket->customer = $this->customers->findOneByEmail($fromMail);
            $ticket->assignee = '' !== trim($this->defaultAssignee) ? trim($this->defaultAssignee) : null;
            $this->em->persist($ticket);
        }
        $ticket->updatedAt = new \DateTimeImmutable();

        $mail = new SupportMessage();
        $mail->ticket = $ticket;
        $mail->direction = SupportMessageDirection::Inbound;
        $mail->status = SupportMessageStatus::Received;
        $mail->subject = mb_substr($subject, 0, 500);
        $mail->body = mb_substr($body, 0, 30000);
        $mail->fromAddress = mb_substr($fromMail, 0, 255);
        $mail->toAddress = $this->ownAddress;
        $mail->messageId = mb_substr($id, 0, 255);
        $mail->inReplyTo = $inReplyTo ? mb_substr($inReplyTo, 0, 255) : null;
        $mail->createdAt = $received;

        return $mail;
    }
}
