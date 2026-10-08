<?php

namespace App\Service\Mail;

use App\Entity\EmailMessage;
use App\Enum\MailDirection;
use App\Enum\MailStatus;
use App\Enum\MailType;
use App\Repository\CustomerRepository;
use App\Repository\EmailMessageRepository;
use Carbon\Carbon;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Webklex\PHPIMAP\ClientManager;
use Webklex\PHPIMAP\Message;

/**
 * Liest eingehende Mails per IMAP (rein lesend, Mails bleiben ungelesen auf dem Server).
 * Verwendet webklex/php-imap (reines PHP, kein ext-imap nötig – ext-imap wurde aus PHP 8.4 entfernt).
 */
final class ImapMailboxReader
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CustomerRepository $customers,
        private readonly EmailMessageRepository $mails,
        #[Autowire('%env(IMAP_HOST)%')] private readonly string $host,
        #[Autowire('%env(int:IMAP_PORT)%')] private readonly int $port,
        #[Autowire('%env(IMAP_ENCRYPTION)%')] private readonly string $encryption,
        #[Autowire('%env(IMAP_USERNAME)%')] private readonly string $username,
        #[Autowire('%env(IMAP_PASSWORD)%')] private readonly string $password,
        #[Autowire('%env(bool:IMAP_VALIDATE_CERT)%')] private readonly bool $validateCert,
        #[Autowire('%app.mail_from%')] private readonly string $ownAddress,
    ) {
    }

    public function isConfigured(): bool
    {
        return '' !== trim($this->host) && '' !== trim($this->username);
    }

    /**
     * @return list<EmailMessage> neu importierte, bereits gespeicherte Mails
     */
    public function fetchNew(int $days = 14): array
    {
        if (!$this->isConfigured()) {
            throw new \RuntimeException('IMAP ist nicht konfiguriert (IMAP_HOST / IMAP_USERNAME in .env.local setzen).');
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
    private function toEntity(Message $message, array &$seen): ?EmailMessage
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
        if (isset($seen[$id]) || $this->mails->existsMessageId($id)) {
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

        $customer = $this->customers->findOneByEmail($fromMail);
        if (!$customer && $inReplyTo) {
            $customer = $this->mails->findOneBy(['messageId' => $inReplyTo])?->customer;
        }

        $mail = new EmailMessage();
        $mail->customer = $customer;
        $mail->direction = MailDirection::Inbound;
        $mail->status = MailStatus::Received;
        $mail->type = MailType::Reply;
        $mail->subject = mb_substr($subject, 0, 500);
        $mail->body = mb_substr($body, 0, 30000);
        $mail->fromAddress = $fromMail;
        $mail->toAddress = $this->ownAddress;
        $mail->messageId = mb_substr($id, 0, 255);
        $mail->inReplyTo = $inReplyTo ? mb_substr($inReplyTo, 0, 255) : null;
        $mail->receivedAt = $received;

        return $mail;
    }
}
