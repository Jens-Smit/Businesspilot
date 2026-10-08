<?php

namespace App\Service\Ai;

use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;

/**
 * Ruft einen Agent auf und erwartet ein JSON-Objekt als Antwort (robust gegen Code-Fences / Vortext).
 */
final class JsonResponder
{
    /** @return array<string, mixed> */
    public static function call(AgentInterface $agent, string $system, string $user, float $temperature = 0.4, int $attempts = 2): array
    {
        $last = null;
        for ($i = 1; $i <= $attempts; ++$i) {
            try {
                $messages = new MessageBag(Message::forSystem($system), Message::ofUser($user));
                $content = $agent->call($messages, ['temperature' => $temperature])->getContent();
                if (!\is_string($content)) {
                    throw new \RuntimeException('Unerwarteter Antworttyp der KI.');
                }

                return self::decode($content);
            } catch (\Throwable $e) {
                $last = $e;
                if ($i < $attempts) {
                    usleep(1_500_000 * $i); // Rate-Limits der API abfedern
                }
            }
        }

        throw new \RuntimeException('KI-Anfrage fehlgeschlagen: '.($last?->getMessage() ?? 'unbekannt'), 0, $last);
    }

    /** @return array<string, mixed> */
    public static function decode(string $raw): array
    {
        $raw = trim($raw);
        $start = strpos($raw, '{');
        $end = strrpos($raw, '}');
        if (false === $start || false === $end || $end <= $start) {
            throw new \RuntimeException('Keine JSON-Antwort erhalten: '.mb_substr($raw, 0, 200));
        }

        $data = json_decode(substr($raw, $start, $end - $start + 1), true, 512, \JSON_THROW_ON_ERROR);
        if (!\is_array($data)) {
            throw new \RuntimeException('JSON-Antwort ist kein Objekt.');
        }

        return $data;
    }
}
