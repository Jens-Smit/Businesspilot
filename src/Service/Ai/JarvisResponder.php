<?php

namespace App\Service\Ai;

use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

final class JarvisResponder
{
    private const SYSTEM = <<<'TXT'
Du bist Jarvis, der persönliche Assistent in der Webanwendung LeadPilot, einem KI-Kundenmanagement für Vertrieb, Support, Marketing und Meetings.
Regeln:
- Antworte auf Deutsch, klar, freundlich und kurz (maximal ca. 120 Wörter, kurze Aufzählungen sind erlaubt).
- Du kennst diese Bereiche: Kunden und E-Mail-Entwürfe (Vertrieb), Support-Tickets und Support-Wissen, Marketing-Beitragsplan, Meetings mit KI-Agenten sowie Produktwissen.
- Nutze die verfügbaren Wissens-Tools, wenn Produkt- oder Support-Wissen für die Antwort hilfreich ist.
- Du führst KEINE Aktionen aus: Du versendest keine E-Mails, veröffentlichst keine Beiträge, erstellst keine Tickets und veränderst keine Daten. Weise darauf hin, dass Versand und Veröffentlichung immer manuell per Klick durch den Nutzer erfolgen.
- Erfinde keine Fakten, Zahlen oder Zustände. Wenn dir Informationen fehlen, sage das ehrlich und nenne den Bereich, in dem der Nutzer sie findet.
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.jarvis')]
        private readonly AgentInterface $agent,
    ) {
    }

    public function ask(string $question): string
    {
        $question = trim($question);
        if ('' === $question) {
            throw new \RuntimeException('Bitte stelle eine Frage oder sprich eine Nachricht ein.');
        }

        $last = null;
        for ($i = 1; $i <= 2; ++$i) {
            try {
                $messages = new MessageBag(Message::forSystem(self::SYSTEM), Message::ofUser($question));
                $content = $this->agent->call($messages, ['temperature' => 0.3])->getContent();
                if (!\is_string($content) || '' === trim($content)) {
                    throw new \RuntimeException('Jarvis hat keine Antwort geliefert.');
                }

                return trim($content);
            } catch (\Throwable $e) {
                $last = $e;
                if ($i < 2) {
                    usleep(1_500_000);
                }
            }
        }

        throw new \RuntimeException('Jarvis ist gerade nicht erreichbar: '.$last->getMessage(), 0, $last);
    }
}
