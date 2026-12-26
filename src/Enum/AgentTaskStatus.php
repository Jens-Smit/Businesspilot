<?php

namespace App\Enum;

/**
 * Status einer Agent-Teilaufgabe in einem Meeting.
 */
enum AgentTaskStatus: string
{
    case Planned = 'planned';
    case Queued = 'queued';
    case Running = 'running';
    case WaitingForInput = 'waiting_for_input';
    case WaitingForApproval = 'waiting_for_approval';
    case Completed = 'completed';
    case Failed = 'failed';
    case Cancelled = 'cancelled';
    case Blocked = 'blocked';

    public function isFinished(): bool
    {
        return \in_array($this, [self::Completed, self::Failed, self::Cancelled], true);
    }
}
