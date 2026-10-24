<?php

namespace App\Service\Support;

use App\Entity\SupportIssueDraft;
use App\Entity\SupportMessage;
use App\Entity\SupportTicket;
use App\Enum\SupportPriority;
use App\Enum\SupportTicketStatus;
use App\Repository\SupportIssueDraftRepository;
use App\Repository\SupportMessageRepository;
use App\Service\Ai\JsonResponder;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Analysiert ein Support-Ticket mit der KI (Mistral): Kategorie, Priorität und Zusammenfassung.
 * Erstellt daraus einen Antwort-ENTWURF (Wissensbasis) und – bei erkanntem Fehler oder
 * Verbesserungswunsch – einen GitHub-Issue-ENTWURF. Beides liegt zur FREIGABE im Dashboard bereit;
 * versendet oder auf GitHub erstellt wird hier nie etwas.
 */
final class SupportTriage
{
    private const SYSTEM = <<<'TXT'
Du triagierst eingehende Support-Anfragen (E-Mails) für die Gastronomie-Software GastroOS ("Vision Gastro") und bewertest die letzte Nachricht des Kunden.
Erlaubte Felder der JSON-Antwort:
- "category": kurzer Themenbereich auf Deutsch, z. B. "Zugang/Passwort", "Reservierung", "Dienstplan", "Zeiterfassung", "Lohnabrechnung", "Verträge", "Abrechnung/Abo", "Schnittstellen", "Sonstiges"
- "priority": "low" | "normal" | "high" | "urgent" – "urgent" nur bei vollständiger Blockierung des Betriebs (z. B. Login oder Stempeln nicht möglich)
- "summary": Zusammenfassung der Anfrage in max. 2 Sätzen auf Deutsch
- "needs_issue": true, wenn die Anfrage einen FEHLER in der Anwendung (Bug, Fehlverhalten, Fehlermeldung) oder einen konkreten VERBESSERUNGSWUNSCH enthält. Bei reinen Bedienungsfragen oder How-tos false.
- "issue_type": "bug" | "improvement" | "none" (passend zu needs_issue)
- "issue_title": bei needs_issue true: prägnanter Issue-Titel auf Deutsch (max. 80 Zeichen), sonst ""
- "issue_body": bei needs_issue true: strukturierte Beschreibung mit den Abschnitten "Zusammenfassung", "Schritte zum Nachvollziehen" (falls im Text genannt, sonst "nicht genannt"), "Erwartetes Verhalten", "Tatsächliches Verhalten" auf Deutsch. Sonst "".
Antworte AUSSCHLIESSLICH mit JSON, ohne Erklärung, ohne Markdown-Codeblock.
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.analyst')]
        private readonly AgentInterface $agent,
        private readonly SupportReplyGenerator $generator,
        private readonly SupportMessageRepository $messages,
        private readonly SupportIssueDraftRepository $issues,
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function process(SupportTicket $ticket): void
    {
        $inbound = $this->messages->findLatestInbound($ticket);
        if (!$inbound) {
            return;
        }

        // 1) Klassifizierung
        $classification = [];
        try {
            $user = 'Betreff: '.$ticket->subject."\n\nNachricht:\n".mb_substr($inbound->body, 0, 4000);
            $classification = JsonResponder::call($this->agent, self::SYSTEM, $user, 0.1);
        } catch (\Throwable $e) {
            $this->logger->warning('Support-Klassifizierung fehlgeschlagen: '.$e->getMessage());
        }

        $ticket->aiCategory = mb_substr(trim((string) ($classification['category'] ?? '')), 0, 100) ?: null;
        $ticket->aiSummary = mb_substr(trim((string) ($classification['summary'] ?? '')), 0, 1000) ?: null;
        $priority = SupportPriority::tryFrom((string) ($classification['priority'] ?? ''));
        if (SupportTicketStatus::New === $ticket->status && null !== $priority) {
            $ticket->priority = $priority;
        }

        // 2) GitHub-Issue-ENTWURF bei erkanntem Fehler/Verbesserungswunsch (Freigabe erforderlich)
        if (!empty($classification['needs_issue']) && !$this->issues->hasPending($ticket)) {
            try {
                $issueType = (string) ($classification['issue_type'] ?? 'bug');
                $issueType = \in_array($issueType, ['bug', 'improvement'], true) ? $issueType : 'bug';
                $draft = new SupportIssueDraft();
                $draft->ticket = $ticket;
                $draft->title = mb_substr(trim((string) ($classification['issue_title'] ?? '')) ?: $ticket->subject, 0, 255);
                $draft->body = $this->buildIssueBody($ticket, $inbound, $issueType, (string) ($classification['issue_body'] ?? ''));
                $draft->issueType = $issueType;
                $draft->labels = 'improvement' === $issueType ? ['enhancement', 'support'] : ['bug', 'support'];
                $this->em->persist($draft);
            } catch (\Throwable $e) {
                $this->logger->warning('Issue-Entwurf fehlgeschlagen: '.$e->getMessage());
            }
        }

        // 3) Antwort-ENTWURF aus der Wissensbasis (Freigabe erforderlich)
        if (!$this->messages->hasPendingReply($ticket)) {
            try {
                usleep(1_000_000);
                $reply = $this->generator->generateReply($ticket, $inbound);
                $this->em->persist($reply);
            } catch (\Throwable $e) {
                $this->logger->warning('Antwort-Entwurf fehlgeschlagen: '.$e->getMessage());
            }
        }

        if (SupportTicketStatus::New === $ticket->status) {
            $ticket->status = SupportTicketStatus::AwaitingApproval;
        }
        $ticket->updatedAt = new \DateTimeImmutable();
        $this->em->flush();
    }

    private function buildIssueBody(SupportTicket $ticket, SupportMessage $inbound, string $issueType, string $description): string
    {
        $lines = [
            '### '.('improvement' === $issueType ? 'Verbesserungsvorschlag' : 'Fehlermeldung'),
            '',
            '_Automatisch durch den Support Pilot aus einer Support-E-Mail vorbereitet. Bitte vor dem Bearbeiten prüfen._',
            '',
        ];

        $description = trim($description);
        if ('' !== $description) {
            $lines[] = $description;
            $lines[] = '';
        }

        $lines[] = '### Ursprüngliche Anfrage';
        $lines[] = '- Absender: '.$ticket->requester();
        if ($ticket->customer) {
            $lines[] = '- bekannter Kunde: '.$ticket->customer->company;
        }
        $lines[] = '- Betreff: '.$ticket->subject;
        $lines[] = '- Nachricht:';
        $lines[] = '> '.str_replace("\n", "\n> ", mb_substr($inbound->body, 0, 3000));

        return implode("\n", $lines);
    }
}
