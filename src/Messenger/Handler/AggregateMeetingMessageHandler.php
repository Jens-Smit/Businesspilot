<?php

namespace App\Messenger\Handler;

use App\Entity\Meeting;
use App\Enum\MeetingStatus;
use App\Message\AggregateMeetingMessage;
use App\Repository\MeetingRepository;
use App\Service\Agent\ResultAggregator;
use App\Service\Meeting\MeetingService;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Aggregiert die Ergebnisse eines Meetings asynchron, sobald keine offenen
 * Tasks mehr existieren: Critic prueft, Moderator fasst zusammen, Meeting
 * geht in den Wartezustand fuer den Benutzer.
 */
#[AsMessageHandler]
final readonly class AggregateMeetingMessageHandler
{
    public function __construct(
        private MeetingRepository $meetings,
        private ResultAggregator $aggregator,
        private MeetingService $meetingService,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(AggregateMeetingMessage $message): void
    {
        $meeting = $this->meetings->find($message->meetingId);
        if (!$meeting instanceof Meeting) {
            $this->logger->warning('Aggregations-Nachricht für unbekanntes Meeting verworfen.', ['meetingId' => $message->meetingId]);

            return;
        }

        if ($meeting->isFinished()) {
            $this->logger->info('Aggregations-Nachricht für beendetes Meeting verworfen.', ['meetingId' => $message->meetingId, 'status' => $meeting->status->value]);

            return;
        }

        if ([] !== $this->aggregator->openTasks($meeting)) {
            $this->logger->debug('Noch offene Tasks, Aggregation übersprungen.', ['meetingId' => $message->meetingId]);

            return;
        }

        try {
            $summary = $this->aggregator->aggregate($meeting);
            $this->meetingService->postAgentMessage($meeting, 'moderator', sprintf("Zusammenfassung:\n%s", $summary));
        } catch (\Throwable $e) {
            $this->logger->error('Aggregation fehlgeschlagen: '.$e->getMessage(), ['meetingId' => $message->meetingId]);
            $this->meetingService->postSystemMessage($meeting, 'Die Zusammenfassung der Ergebnisse ist fehlgeschlagen. Bitte über den Meeting-Verlauf prüfen oder erneut versuchen.');

            return;
        }

        if (MeetingStatus::Running === $meeting->status) {
            $this->meetingService->transition($meeting, MeetingStatus::WaitingForUser);
            $this->meetingService->record($meeting, 'meeting.waiting_for_user', []);
        }
    }
}
