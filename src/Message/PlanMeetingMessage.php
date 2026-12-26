<?php

namespace App\Message;

/**
 * Fordert den Moderator auf, fuer ein Meeting einen validierten Aufgabenplan
 * zu erzeugen und ausfuehrbare Tasks in die Queue zu stellen (Worker).
 */
final readonly class PlanMeetingMessage
{
    public function __construct(
        public int $meetingId,
    ) {
    }
}
