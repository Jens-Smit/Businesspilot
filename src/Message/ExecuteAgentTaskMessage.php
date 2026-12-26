<?php

namespace App\Message;

/**
 * Fordert die Ausfuehrung eines Agent-Tasks im Worker an (nur ID-Transport).
 */
final readonly class ExecuteAgentTaskMessage
{
    public function __construct(
        public int $taskId,
    ) {
    }
}
