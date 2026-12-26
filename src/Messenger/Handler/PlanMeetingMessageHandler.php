<?php

namespace App\Messenger\Handler;

use App\Entity\Meeting;
use App\Message\PlanMeetingMessage;
use App\Repository\MeetingRepository;
use App\Service\Meeting\MeetingPlanner;
use App\Service\Meeting\MeetingService;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Plant ein Meeting asynchron: Moderator erzeugt den Plan, dieser wird
 * validiert, Tasks werden angelegt und dispatcht.
 */
#[AsMessageHandler]
final readonly class PlanMeetingMessageHandler
{
    public function __construct(
        private MeetingRepository $meetings,
        private MeetingPlanner $planner,
        private MeetingService $meetingService,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(PlanMeetingMessage $message): void
    {
        $meeting = $this->meetings->find($message->meetingId);
        if (!$meeting instanceof Meeting) {
            $this->logger->warning('Planungs-Nachricht für unbekanntes Meeting verworfen.', ['meetingId' => $message->meetingId]);

            return;
        }

        if ($meeting->isFinished()) {
            $this->logger->info('Planungs-Nachricht für beendetes Meeting verworfen.', ['meetingId' => $message->meetingId, 'status' => $meeting->status->value]);

            return;
        }

        try {
            $dispatched = $this->planner->planAndDispatch($meeting);
            $this->meetingService->postSystemMessage($meeting, sprintf(
                'Der Moderator hat einen Arbeitsplan erstellt. %d Teilaufgabe(n) gestartet, Details in der Aufgabenübersicht.',
                $dispatched,
            ));
        } catch (\Throwable $e) {
            $this->logger->error('Meeting-Planung fehlgeschlagen: '.$e->getMessage(), ['meetingId' => $message->meetingId]);
            $this->meetingService->postSystemMessage($meeting, 'Die Planung des Meetings ist fehlgeschlagen. Bitte das Ziel präzisieren und erneut starten oder direkt eine Nachricht schreiben.');
        }
    }
}
