<?php

namespace App\Messenger\Handler;

use App\Entity\Meeting;
use App\Entity\MeetingMessage;
use App\Message\ModerateMeetingMessage;
use App\Repository\MeetingMessageRepository;
use App\Repository\MeetingRepository;
use App\Service\Meeting\MeetingService;
use App\Service\Meeting\ModeratorResponder;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Verarbeitet Moderations-Anfragen asynchron im Worker:
 * Der Modellaufruf laeuft damit ausserhalb des HTTP-Requests.
 */
#[AsMessageHandler]
final readonly class ModerateMeetingMessageHandler
{
    public function __construct(
        private MeetingRepository $meetings,
        private MeetingMessageRepository $messages,
        private MeetingService $meetingService,
        private ModeratorResponder $moderator,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(ModerateMeetingMessage $message): void
    {
        $meeting = $this->meetings->find($message->meetingId);
        if (!$meeting instanceof Meeting) {
            $this->logger->warning('Moderations-Nachricht für unbekanntes Meeting verworfen.', ['meetingId' => $message->meetingId]);

            return;
        }

        // Beendete Meetings werden nicht mehr weitergeführt (Idempotenz).
        if ($meeting->isFinished()) {
            $this->logger->info('Moderations-Nachricht für beendetes Meeting verworfen.', ['meetingId' => $message->meetingId, 'status' => $meeting->status->value]);

            return;
        }

        $replyTo = null !== $message->replyToMessageId
            ? $this->messages->find($message->replyToMessageId)
            : null;

        try {
            $content = $this->moderator->respond($meeting);
        } catch (\Throwable $e) {
            $this->logger->error('Moderator-Antwort fehlgeschlagen: '.$e->getMessage(), ['meetingId' => $message->meetingId]);
            $this->meetingService->postSystemMessage($meeting, 'Die Antwort des Moderators ist fehlgeschlagen. Bitte erneut senden oder das Meeting neu starten.');

            return;
        }

        if ('' === $content) {
            $this->logger->warning('Moderator lieferte leere Antwort.', ['meetingId' => $message->meetingId]);

            return;
        }

        $this->meetingService->postAgentMessage($meeting, 'moderator', $content, $replyTo instanceof MeetingMessage ? $replyTo : null);
    }
}
