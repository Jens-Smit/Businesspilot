<?php

namespace App\Message;

/**
 * Fordert den Moderator auf, auf den aktuellen Meeting-Verlauf zu antworten.
 * Es werden nur IDs transportiert, keine Entities oder grossen Inhalte.
 */
final readonly class ModerateMeetingMessage
{
    public function __construct(
        public int $meetingId,
        public ?int $replyToMessageId = null,
    ) {
    }
}
