<?php

namespace App\Service\Support;

use App\Entity\SupportTicket;
use Psr\Log\LoggerInterface;

/**
 * Ruft das Support-Postfach ab und lässt jede neue Anfrage von der KI triagieren
 * (Kategorie, Priorität, Antwort-ENTWURF, Issue-ENTWURF). Versendet wird hier nie etwas.
 */
final class SupportMailSync
{
    public function __construct(
        private readonly ImapSupportReader $reader,
        private readonly SupportTriage $triage,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function isConfigured(): bool
    {
        return $this->reader->isConfigured();
    }

    /** @return array{new:int, triaged:int, errors:list<string>} */
    public function run(int $days = 14): array
    {
        $new = $this->reader->fetchNew($days);

        /** @var array<int, SupportTicket> $tickets */
        $tickets = [];
        foreach ($new as $message) {
            $tickets[$message->ticket->id] = $message->ticket;
        }

        $errors = [];
        foreach ($tickets as $ticket) {
            try {
                $this->triage->process($ticket);
            } catch (\Throwable $e) {
                $this->logger->error('Support-Triage fehlgeschlagen: '.$e->getMessage());
                $errors[] = $e->getMessage();
            }
        }

        return ['new' => \count($new), 'triaged' => \count($tickets), 'errors' => $errors];
    }
}
