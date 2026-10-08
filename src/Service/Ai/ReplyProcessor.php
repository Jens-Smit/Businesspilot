<?php

namespace App\Service\Ai;

use App\Entity\Customer;
use App\Entity\EmailMessage;
use App\Enum\LeadStatus;
use App\Enum\MailStatus;
use App\Enum\MailType;
use App\Enum\Sentiment;
use App\Repository\EmailMessageRepository;
use App\Service\Lead\LeadScorer;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Verarbeitet eingehende Kunden-Mails: klassifizieren, Lead-Status anpassen,
 * obsolete Nachfass-Entwürfe löschen und einen Antwort-ENTWURF vorbereiten (nie automatisch senden).
 */
final class ReplyProcessor
{
    private const SYSTEM = <<<'TXT'
Du analysierst Antworten auf B2B-Vertriebs-E-Mails für ein SaaS-Produkt.
Klassifiziere die letzte Kunden-Nachricht. Erlaubte Werte für "sentiment":
- interested: Interesse, Terminwunsch, bittet um Angebot/Demo
- question: sachliche Rückfrage ohne klares Ja oder Nein
- not_interested: Absage, kein Bedarf
- out_of_office: automatische Abwesenheitsnotiz
- unsubscribe: möchte keine weiteren E-Mails erhalten / Abmeldung / Widerspruch gegen Werbung
- other: alles andere (z. B. Weiterleitung an Kollegen)
Antworte AUSSCHLIESSLICH mit JSON: {"sentiment": "...", "summary": "Zusammenfassung in max. 2 Sätzen auf Deutsch"}
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.analyst')]
        private readonly AgentInterface $agent,
        private readonly EmailGenerator $generator,
        private readonly EmailMessageRepository $mails,
        private readonly LeadScorer $scorer,
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function process(EmailMessage $inbound): void
    {
        $customer = $inbound->customer;
        if (!$customer) {
            return;
        }

        // 1) Klassifizieren
        try {
            $user = 'Kunde: '.$customer->company."\nBetreff: ".$inbound->subject."\n\nNachricht:\n".mb_substr($inbound->body, 0, 3000);
            $result = JsonResponder::call($this->agent, self::SYSTEM, $user, 0.1);
            $inbound->sentiment = Sentiment::tryFrom((string) ($result['sentiment'] ?? '')) ?? Sentiment::Other;
            $inbound->aiSummary = mb_substr((string) ($result['summary'] ?? ''), 0, 1000) ?: null;
        } catch (\Throwable $e) {
            $this->logger->warning('Antwort-Analyse fehlgeschlagen: '.$e->getMessage());
        }

        // 2) Lead-Status / Opt-out
        $this->applyStatus($customer, $inbound->sentiment);
        $this->scorer->apply($customer);

        // 3) Offene Nachfass-Entwürfe sind jetzt überholt
        foreach ($customer->emails as $mail) {
            if (MailStatus::Draft === $mail->status && MailType::FollowUp === $mail->type) {
                $this->em->remove($mail);
            }
        }
        $this->em->flush();

        // 4) Antwort-Entwurf vorbereiten
        $needsReply = null === $inbound->sentiment
            || \in_array($inbound->sentiment, [Sentiment::Interested, Sentiment::Question, Sentiment::Other], true);
        if ($needsReply && !$customer->optOut && $inbound->fromAddress) {
            try {
                usleep(1_000_000);
                $draft = $this->generator->generateReply($inbound);
                $this->em->persist($draft);
                $this->em->flush();
            } catch (\Throwable $e) {
                $this->logger->warning('Antwort-Entwurf fehlgeschlagen: '.$e->getMessage());
            }
        }
    }

    private function applyStatus(Customer $customer, ?Sentiment $sentiment): void
    {
        if (LeadStatus::Won === $customer->status) {
            return;
        }

        switch ($sentiment) {
            case Sentiment::OutOfOffice:
                return;
            case Sentiment::Unsubscribe:
                $customer->optOut = true;
                $customer->status = LeadStatus::Lost;

                return;
            case Sentiment::NotInterested:
                $customer->status = LeadStatus::Lost;

                return;
            default:
                $new = Sentiment::Interested === $sentiment ? LeadStatus::Interested : LeadStatus::Replied;
                // Nie zurückstufen (z. B. Demo -> Replied); Verloren/Nicht qualifiziert dürfen wieder aufleben
                if ($new->rank() > $customer->status->rank()) {
                    $customer->status = $new;
                }
        }
    }
}
