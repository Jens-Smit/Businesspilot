<?php

namespace App\Service\Mail;

use App\Entity\EmailMessage;
use App\Enum\LeadStatus;
use App\Enum\MailStatus;
use App\Enum\MailType;
use App\Service\Lead\LeadScorer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

/**
 * EINZIGE Stelle im System, die E-Mails versendet.
 * Wird ausschließlich aus MailController::send() (POST mit CSRF-Token, ausgelöst durch den User) aufgerufen.
 */
final class EmailSender
{
    public function __construct(
        private readonly MailerInterface $mailer,
        private readonly EntityManagerInterface $em,
        private readonly LeadScorer $scorer,
        #[Autowire('%app.mail_from%')]
        private readonly string $fromAddress,
        #[Autowire('%app.mail_from_name%')]
        private readonly string $fromName,
    ) {
    }

    public function send(EmailMessage $message): void
    {
        if (MailStatus::Draft !== $message->status) {
            throw new \RuntimeException('Nur Entwürfe können gesendet werden.');
        }
        $to = trim((string) $message->toAddress);
        if (!filter_var($to, \FILTER_VALIDATE_EMAIL)) {
            throw new \RuntimeException('Die Empfängeradresse ist ungültig.');
        }
        if ('' === trim($message->subject) || '' === trim($message->body)) {
            throw new \RuntimeException('Betreff und Text dürfen nicht leer sein.');
        }
        $customer = $message->customer;
        if ($customer?->optOut) {
            throw new \RuntimeException('Dieser Kunde hat die Kontaktaufnahme abgelehnt (Opt-out).');
        }

        $domain = substr(strrchr($this->fromAddress, '@') ?: '@leadpilot.local', 1);
        $messageId = bin2hex(random_bytes(16)).'@'.$domain;

        $email = (new Email())
            ->from(new Address($this->fromAddress, $this->fromName))
            ->to($to)
            ->subject($message->subject)
            ->text($message->body);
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
        $message->status = MailStatus::Sent;
        $message->sentAt = $now;
        $message->messageId = $messageId;
        $message->fromAddress = $this->fromAddress;

        if ($customer) {
            $customer->lastContactedAt = $now;
            if (MailType::FollowUp === $message->type) {
                ++$customer->followUpCount;
            }
            if (LeadStatus::New === $customer->status) {
                $customer->status = LeadStatus::Contacted;
            }
            $this->scorer->apply($customer);
        }

        $this->em->flush();
    }
}
