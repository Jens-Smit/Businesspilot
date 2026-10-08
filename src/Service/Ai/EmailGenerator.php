<?php

namespace App\Service\Ai;

use App\Entity\Customer;
use App\Entity\EmailMessage;
use App\Entity\EmailTemplate;
use App\Enum\MailDirection;
use App\Enum\MailStatus;
use App\Enum\MailType;
use App\Repository\AiInsightRepository;
use App\Repository\EmailMessageRepository;
use App\Repository\ProductKnowledgeRepository;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Erzeugt E-Mail-ENTWÜRFE mit Mistral (Symfony AI). Versendet wird hier nie etwas.
 */
final class EmailGenerator
{
    private const SYSTEM = <<<'TXT'
Du bist ein erfahrener B2B-Vertriebsmitarbeiter und schreibst persönliche, kurze E-Mails auf Deutsch für ein SaaS-Produkt.

Regeln:
- Sprache: Deutsch, Sie-Form, professionell aber menschlich. Keine Floskeln, kein Marketing-Sprech, keine Ausrufezeichen-Ketten.
- Länge: maximal 130 Wörter im Fließtext. Kurze Absätze.
- Individualisiere konkret anhand der Kundendaten (Branche, Größe, Standort, Beschreibung, Digitalisierungsgrad). Erfinde NIEMALS Fakten, Zahlen, Kunden, Referenzen oder Funktionen. Nutze für Produktaussagen nur das bereitgestellte Produktwissen oder das Tool "product_knowledge".
- Anrede: Ist ein Ansprechpartner bekannt, aber das Geschlecht unklar, schreibe "Guten Tag Vorname Nachname,". Ist kein Name bekannt, schreibe "Guten Tag,".
- Genau ein klarer, niedrigschwelliger Call-to-Action (z. B. ein kurzes 15-Minuten-Gespräch).
- Keine Platzhalter in eckigen oder geschweiften Klammern im Ergebnis.
- Gib KEINE Grußformel und KEINE Signatur aus. Der Text endet mit dem Call-to-Action.
- Die Vorlage dient als Struktur und Tonalitätsvorbild. Nicht wörtlich kopieren, sondern individualisieren.

Antworte AUSSCHLIESSLICH mit einem JSON-Objekt, ohne Erklärung, ohne Markdown-Codeblock.
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.mailer')]
        private readonly AgentInterface $agent,
        private readonly ProductKnowledgeRepository $knowledge,
        private readonly AiInsightRepository $insights,
        private readonly EmailMessageRepository $mails,
        private readonly TemplateSelector $selector,
        #[Autowire('%app.product_name%')]
        private readonly string $productName,
        #[Autowire('%app.mail_signature%')]
        private readonly string $signature,
    ) {
    }

    public function generateAcquisition(Customer $customer, ?EmailTemplate $template = null): EmailMessage
    {
        $template ??= $this->selector->pick(MailType::Acquisition);

        $task = 'Schreibe eine Erstansprache (Kaltakquise) an diesen Kunden. Gib JSON zurück: {"subject": "...", "body": "..."}. '
            .'Der Betreff soll konkret, kurz (max. 8 Wörter) und ohne Clickbait sein.';

        return $this->build($customer, MailType::Acquisition, $template, $task, 0);
    }

    public function generateFollowUp(Customer $customer, ?EmailTemplate $template = null): EmailMessage
    {
        $template ??= $this->selector->pick(MailType::FollowUp);
        $number = $customer->followUpCount + 1;

        $previous = '';
        foreach ($this->mails->findThread($customer, 4) as $m) {
            $previous .= ($m->isInbound() ? '[KUNDE]' : '[WIR]').' Betreff: '.$m->subject."\n".mb_substr($m->body, 0, 800)."\n---\n";
        }

        $task = "Schreibe die {$number}. Nachfass-Mail, weil der Kunde auf unsere bisherige Mail nicht geantwortet hat. "
            .'Beziehe dich kurz auf die vorherige Mail, bringe einen NEUEN Aspekt oder Nutzen ein (nicht nur "haben Sie meine Mail gesehen?") '
            ."und bleibe höflich ohne Druck. Bisheriger Verlauf:\n".$previous."\n"
            .'Gib JSON zurück: {"subject": "...", "body": "..."}. Der Betreff beginnt mit "Re: " gefolgt vom ursprünglichen Betreff, wenn sinnvoll.';

        return $this->build($customer, MailType::FollowUp, $template, $task, $number);
    }

    /** Antwort-Entwurf auf eine eingegangene Kunden-Mail */
    public function generateReply(EmailMessage $inbound): EmailMessage
    {
        $customer = $inbound->customer;

        $thread = '';
        if ($customer) {
            foreach ($this->mails->findThread($customer, 6) as $m) {
                $thread .= ($m->isInbound() ? '[KUNDE]' : '[WIR]').' '.$m->date()->format('d.m.Y').' – Betreff: '.$m->subject."\n"
                    .mb_substr($m->body, 0, 1500)."\n---\n";
            }
        }
        $user = (null === $customer
            ? "KUNDENDATEN:\n(keine Kundendaten – nutze nur die vorliegende Mail als Kontext)"
            : "KUNDENDATEN:\n".$this->customerBlock($customer))
            ."\n\nPRODUKTWISSEN:\n".$this->pinnedKnowledge()
            ."\n\nBISHERIGER VERLAUF (älteste zuerst):\n".$thread
            ."\n\nAUFGABE: Schreibe eine passende Antwort auf die letzte Kunden-Nachricht. Beantworte Fragen konkret und ehrlich. "
            .'Wenn eine Information fehlt (Produktwissen reicht nicht), sage, dass du sie nachreichst – erfinde nichts. '
            .'Bei Interesse schlage 2 konkrete Terminoptionen-Zeiträume für ein kurzes Gespräch oder eine Demo vor. '
            .'Gib JSON zurück: {"body": "..."}';

        $data = JsonResponder::call($this->agent, self::SYSTEM, $user, 0.5);

        $mail = new EmailMessage();
        $mail->customer = $customer;
        $mail->direction = MailDirection::Outbound;
        $mail->status = MailStatus::Draft;
        $mail->type = MailType::Reply;
        $mail->subject = preg_match('/^(re|aw):/i', $inbound->subject) ? $inbound->subject : 'Re: '.$inbound->subject;
        $mail->body = $this->finalize((string) ($data['body'] ?? ''));
        $mail->toAddress = $inbound->fromAddress ?? $customer?->contactEmail;
        $mail->inReplyTo = $inbound->messageId;
        $mail->aiGenerated = true;
        $mail->variant = 'Antwort-Entwurf';

        return $mail;
    }

    private function build(Customer $customer, MailType $type, ?EmailTemplate $template, string $task, int $followUpNumber): EmailMessage
    {
        $user = "KUNDENDATEN:\n".$this->customerBlock($customer)."\n\n";

        if ($template) {
            $user .= "VORLAGE (Struktur und Tonalität):\nBetreff-Vorgabe: {$template->subject}\nText:\n{$template->body}\n";
            if ($template->instructions) {
                $user .= "Zusatzanweisungen zur Vorlage: {$template->instructions}\n";
            }
            $user .= "\n";
        }

        $user .= "PRODUKT: {$this->productName}\nPRODUKTWISSEN:\n".$this->pinnedKnowledge()
            ."\n(Weitere Details kannst du mit dem Tool product_knowledge nachschlagen.)\n\n";

        $insight = $this->insights->findActive();
        if ($insight) {
            $user .= "ERKENNTNISSE AUS BISHERIGEN KAMPAGNEN (berücksichtige sie, um die Antwortquote zu erhöhen):\n"
                .mb_substr($insight->content, 0, 1800)."\n\n";
        }

        $user .= 'AUFGABE: '.$task;

        $data = JsonResponder::call($this->agent, self::SYSTEM, $user, 0.7);

        $subject = trim((string) ($data['subject'] ?? ''));
        $body = trim((string) ($data['body'] ?? ''));
        if ('' === $subject || '' === $body) {
            throw new \RuntimeException('Die KI hat keinen vollständigen Betreff/Text geliefert.');
        }

        $mail = new EmailMessage();
        $mail->customer = $customer;
        $mail->direction = MailDirection::Outbound;
        $mail->status = MailStatus::Draft;
        $mail->type = $type;
        $mail->subject = mb_substr($subject, 0, 200);
        $mail->body = $this->finalize($body);
        $mail->toAddress = $customer->contactEmail;
        $mail->variant = $template->name ?? 'ohne Vorlage';
        $mail->followUpNumber = $followUpNumber;
        $mail->aiGenerated = true;

        return $mail;
    }

    private function finalize(string $body): string
    {
        $body = trim($body);
        $signature = str_replace('\n', "\n", $this->signature);

        return $body."\n\nMit freundlichen Grüßen\n".$signature;
    }

    private function pinnedKnowledge(): string
    {
        $out = '';
        foreach ($this->knowledge->findPinned() as $entry) {
            $out .= '### '.$entry->title."\n".$entry->content."\n\n";
        }

        return '' === $out ? '(Noch keine angehefteten Produktinfos hinterlegt – nutze das Tool product_knowledge.)' : mb_substr($out, 0, 6000);
    }

    private function customerBlock(Customer $c): string
    {
        $lines = [
            'Unternehmen' => $c->company,
            'Ansprechpartner' => $c->contactName,
            'Branche' => $c->industry,
            'Standort' => trim(($c->zip ?? '').' '.($c->city ?? '')),
            'Mitarbeiter' => $c->employeeCount,
            'Sitzplätze/Arbeitsplätze' => $c->seats,
            'Digitalisierungsquote' => null !== $c->digitalizationRate ? $c->digitalizationRate.' %' : null,
            'Beschreibung' => $c->description,
            'Notizen des Vertriebs' => $c->notes,
            'Website' => $c->website,
        ];

        $out = '';
        foreach ($lines as $label => $value) {
            if (null !== $value && '' !== trim((string) $value)) {
                $out .= "- {$label}: {$value}\n";
            }
        }

        return $out;
    }
}
