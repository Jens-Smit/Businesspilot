<?php

namespace App\Service\Support;

use App\Entity\SupportMessage;
use App\Enum\SupportTicketStatus;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

/**
 * EINZIGE Stelle im System, die Support-E-Mails versendet (über das eigene
 * Support-SMTP-Konto, getrennt vom Vertrieb). Wird ausschließlich aus
 * SupportController::replySend() aufgerufen – also erst nach der FREIGABE
 * des Users im Support-Dashboard (POST mit CSRF-Token).
 */
final class SupportMailSender
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly EntityManagerInterface $em,
        #[Autowire('%app.support_mail_from%')]
        private readonly string $fromAddress,
        #[Autowire('%app.support_mail_from_name%')]
        private readonly string $fromName,
    ) {
    }

    public function send(SupportMessage $message): void
    {
        if (!$message->isPending()) {
            throw new \RuntimeException('Nur Entwürfe in Freigabe können gesendet werden. Bitte im Ticket freigeben.');
        }
        $to = trim((string) $message->toAddress);
        if (!filter_var($to, \FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException('Die Empfängeradresse ist ungültig.');
        }
        if ('' === trim($message->subject) || '' === trim($message->body)) {
            throw new \RuntimeException('Betreff und Text dürfen nicht leer sein.');
        }

        $domain = substr(strrchr($this->fromAddress, '@') ?: '@support.local', 1);
        $messageId = bin2hex(random_bytes(16)).'@'.$domain;

        $email = (new Email())
            ->from(new Address($this->fromAddress, $this->fromName))
            ->to($to)
            ->subject($message->subject)
            ->text($message->body);

        // Versand über den getrennten Transport 'support' (SUPPORT_MAILER_DSN, siehe mailer.yaml);
        // Symfony wählt ihn anhand des Headers und entfernt ihn vor dem Versand.
        $email->getHeaders()->addTextHeader('X-Transport', 'support');
        $email->getHeaders()->addIdHeader('Message-ID', $messageId);

        if ($message->inReplyTo) {
            $email->getHeaders()->addIdHeader('In-Reply-To', $message->inReplyTo);
            $email->getHeaders()->addIdHeader('References', $message->inReplyTo);
        }

        try {
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            throw new \RuntimeException('Versand fehlgeschlagen: '.$e->getMessage(), 0, $e);
        }

        $now = new \DateTimeImmutable();
        $message->status = \App\Enum\SupportMessageStatus::Sent;
        $message->sentAt = $now;
        $message->decidedAt = $now;
        $message->messageId = $messageId;
        $message->fromAddress = $this->fromAddress;

        $ticket = $message->ticket;
        if (\in_array($ticket->status, [SupportTicketStatus::New, SupportTicketStatus::AwaitingApproval], true)) {
            $ticket->status = SupportTicketStatus::WaitingForUser;
        }
        $ticket->updatedAt = $now;

        $this->em->flush();
    }
}
