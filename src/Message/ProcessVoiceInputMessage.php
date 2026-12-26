<?php

namespace App\Message;

/**
 * Fordert die Transkription einer Sprachsitzung im Worker an (nur ID-Transport).
 */
final readonly class ProcessVoiceInputMessage
{
    public function __construct(
        public int $voiceSessionId,
    ) {
    }
}
