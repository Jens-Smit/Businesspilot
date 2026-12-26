<?php

namespace App\Service\Meeting;

use App\Entity\Meeting;
use App\Enum\MeetingMessageType;
use App\Repository\MeetingMessageRepository;

/**
 * Baut den Prompt-Kontext eines Meetings aus dem persistierten Verlauf.
 * Nachrichten werden kompakten formattiert und auf ein Limit begrenzt,
 * damit der Modellkontext nicht unkontrolliert waechst.
 */
final class ContextBuilder
{
    private const LABEL = [
        MeetingMessageType::User->value => 'Benutzer',
        MeetingMessageType::Agent->value => 'Agent',
        MeetingMessageType::System->value => 'System',
        MeetingMessageType::Tool->value => 'Tool',
    ];

    public function __construct(
        private readonly MeetingMessageRepository $messages,
    ) {
    }

    /**
     * @param positive-int $maxMessages aeltere Nachrichten werden abgeschnitten
     */
    public function build(Meeting $meeting, int $maxMessages = 40): string
    {
        $thread = $this->messages->findThread($meeting);
        if (\count($thread) > $maxMessages) {
            $thread = \array_slice($thread, -$maxMessages);
        }

        $lines = [
            sprintf('Meeting: %s', $meeting->title),
            sprintf('Ziel: %s', $meeting->goal),
            '',
            'Verlauf:',
        ];

        foreach ($thread as $message) {
            $speaker = null !== $message->participant ? $message->participant->displayName : self::LABEL[$message->messageType->value];
            $lines[] = sprintf('[%s] %s: %s', $message->createdAt->format('H:i'), $speaker, trim($message->content));
        }

        return implode("\n", $lines);
    }
}
