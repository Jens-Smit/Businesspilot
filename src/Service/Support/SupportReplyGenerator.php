<?php

namespace App\Service\Support;

use App\Entity\SupportMessage;
use App\Entity\SupportTicket;
use App\Enum\SupportMessageDirection;
use App\Enum\SupportMessageStatus;
use App\Repository\SupportKnowledgeRepository;
use App\Repository\SupportMessageRepository;
use App\Service\Ai\JsonResponder;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Erzeugt Antwort-ENTWÜRFE für Support-Tickets mit Mistral (Symfony AI) auf Basis
 * der Wissensbasis aus dem GastroOS_help-Repository. Versendet wird hier nie etwas –
 * der Entwurf wartet auf die Freigabe im Support-Dashboard.
 */
final class SupportReplyGenerator
{
    private const SYSTEM = <<<'TXT'
Du bist der deutschsprachige E-Mail-Support des Gastronomie-Betriebssystems GastroOS ("Vision Gastro": Reservierungen, Tischverwaltung, Dienstpläne, Zeiterfassung, Fehlzeiten, Lohnabrechnung, Verträge, Rollen & Rechte, Abrechnung, Schnittstellen).

Regeln:
- Sprache: Deutsch, Sie-Form, freundlich, konkret und lösungsorientiert. Keine Floskeln, keine Ausrufezeichen-Ketten.
- Antworte AUSSCHLIESSLICH mit Fakten aus dem angehefteten Wissen oder dem Tool "support_knowledge". Erfinde keine Menüwege, Funktionen oder Fristen.
- Gibt die Wissensbasis keine Lösung (z. B. bei einem Fehler in der Anwendung), sage das ehrlich in max. 2 Sätzen: Das Problem ist aufgenommen und an die Entwicklung weitergeleitet; sobald es ein Update gibt, erfolgt eine Rückmeldung. Bitte zusätzlich um fehlende Angaben (Schritte zum Nachvollziehen, Browser, Betrieb), falls für das Verständnis nötig.
- Bei Bedienungsfragen: Gib die Lösung als nummerierte Schritte wieder, wie in der Wissensbasis beschrieben.
- Struktur: kurze Anrede ("Guten Tag Vorname Nachname," falls Name bekannt, sonst "Guten Tag,"), danach der Inhalt. Maximal eine Rückfrage.
- Gib KEINE Grußformel und KEINE Signatur aus, keine Platzhalter in eckigen oder geschweiften Klammern.

Antworte AUSSCHLIESSLICH mit einem JSON-Objekt: {"body": "..."} ohne Erklärung, ohne Markdown-Codeblock.
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.support')]
        private readonly AgentInterface $agent,
        private readonly SupportKnowledgeRepository $knowledge,
        private readonly SupportMessageRepository $messages,
        #[Autowire('%app.product_name%')]
        private readonly string $productName,
        #[Autowire('%app.support_signature%')]
        private readonly string $signature,
    ) {
    }

    public function generateReply(SupportTicket $ticket, ?SupportMessage $inbound = null): SupportMessage
    {
        $inbound ??= $this->messages->findLatestInbound($ticket);

        $thread = '';
        foreach ($this->messages->findThread($ticket, 6) as $m) {
            $thread .= ($m->isInbound() ? '[KUNDE]' : '[WIR]').' '.$m->createdAt->format('d.m.Y')."\n".mb_substr($m->body, 0, 1500)."\n---\n";
        }

        $user = "PRODUKT: {$this->productName}\n"
            ."ANGEHEFTETES WISSEN:\n".$this->pinnedKnowledge()
            ."\n(Weitere Details kannst du mit dem Tool support_knowledge nachschlagen.)\n\n"
            ."TICKET #{$ticket->id}: {$ticket->subject}\n"
            ."ABSENDER: {$ticket->requester()}\n\n"
            ."BISHERIGER VERLAUF (älteste zuerst):\n".$thread."\n\n"
            .'AUFGABE: Schreibe eine passende Antwort auf die letzte Kunden-Nachricht. '
            .'Gib JSON zurück: {"body": "..."}';

        $data = JsonResponder::call($this->agent, self::SYSTEM, $user, 0.3);
        $body = trim((string) ($data['body'] ?? ''));
        if ('' === $body) {
            throw new \RuntimeException('Die KI hat keinen Antworttext geliefert.');
        }

        $mail = new SupportMessage();
        $mail->ticket = $ticket;
        $mail->direction = SupportMessageDirection::Outbound;
        $mail->status = SupportMessageStatus::PendingApproval;
        $mail->subject = preg_match('/^(re|aw):/i', $ticket->subject) ? $ticket->subject : 'Re: '.$ticket->subject;
        $mail->body = $this->finalize($body);
        $mail->toAddress = $inbound?->fromAddress ?? $ticket->requesterEmail;
        $mail->inReplyTo = $inbound?->messageId;
        $mail->aiGenerated = true;

        return $mail;
    }

    private function finalize(string $body): string
    {
        $signature = str_replace('\n', "\n", $this->signature);

        return $body."\n\nMit freundlichen Grüßen\n".$signature;
    }

    private function pinnedKnowledge(): string
    {
        $out = '';
        foreach ($this->knowledge->findPinned() as $entry) {
            $out .= '### '.$entry->title."\n".$entry->content."\n\n";
        }

        return '' === $out ? '(Noch keine angehefteten Einträge in der Wissensbasis – nutze das Tool support_knowledge.)' : mb_substr($out, 0, 6000);
    }
}
