<?php

namespace App\Message;

/**
 * Fordert die Ergebnisaggregation eines Meetings an: Critic prueft, der
 * Moderator fasst zusammen (asynchron im Worker).
 */
final readonly class AggregateMeetingMessage
{
    public function __construct(
        public int $meetingId,
    ) {
    }
}
