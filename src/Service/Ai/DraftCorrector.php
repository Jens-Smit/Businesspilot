<?php

namespace App\Service\Ai;

use App\Entity\EmailMessage;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Korrigiert E-Mail-Entwürfe (Ausdruck, Rechtschreibung, Tonalität) mit Mistral.
 * Es wird nichts versendet; das Ergebnis landet wieder im Entwurf.
 */
final class DraftCorrector
{
    private const SYSTEM = <<<'TXT'
Du bist ein professioneller Lektor für deutsche Geschäfts-E-Mails.
Korrigiere den gegebenen Entwurf:
- Rechtschreibung, Grammatik und Zeichensetzung
- Ausdruck: klar, präzise, professionell (Sie-Form)
- Tonalität: höflich und menschlich, weder steif noch flapsig
Erlaubte Änderungen:
- Formulierungen glätten, doppelte/fehlerhafte Sätze korrigieren, Füllwörter streichen
- Anrede und Grußformel vereinheitlichen (aber keine Signatur ergänzen oder verändern)
Verboten:
- Inhalt, Fakten, Zahlen, Namen, Termine oder Aussagen verändern oder hinzufügen
- Neue Absätze oder Forderungen erfinden
Behalte Sprache, Struktur und Länge des Textes bei (max. ca. 10 % kürzer).
Antworte AUSSCHLIESSLICH mit einem JSON-Objekt, ohne Erklärung, ohne Markdown-Codeblock.
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.mailer')]
        private readonly AgentInterface $agent,
    ) {
    }

    /**
     * Korrigiert den Text eines Entwurfs und schreibt das Ergebnis zurück.
     *
     * @return EmailMessage der aktualisierte Entwurf
     */
    public function correct(EmailMessage $draft): EmailMessage
    {
        if (!$draft->isDraft()) {
            throw new \LogicException('Nur Entwürfe können korrigiert werden.');
        }

        $user = "KORRIGIERENDE E-MAIL\nBetreff: {$draft->subject}\n\nText:\n{$draft->body}\n\n"
            ."AUFGABE: Korrigiere Betreff und Text nach den Regeln. Gib JSON zurück: {\"subject\": \"...\", \"body\": \"...\"}";

        $data = JsonResponder::call($this->agent, self::SYSTEM, $user, 0.2);

        $subject = trim((string) ($data['subject'] ?? ''));
        $body = trim((string) ($data['body'] ?? ''));

        if ('' === $body) {
            throw new \RuntimeException('Die KI hat keinen korrigierten Text geliefert.');
        }

        $draft->subject = '' === $subject ? $draft->subject : mb_substr($subject, 0, 200);
        $draft->body = $body;

        return $draft;
    }
}
