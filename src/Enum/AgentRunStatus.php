<?php

namespace App\Enum;

/**
 * Status eines konkreten Modell-/Tool-Ausfuehrungsversuchs (AgentRun).
 */
enum AgentRunStatus: string
{
    case Queued = 'queued';
    case Running = 'running';
    case Succeeded = 'succeeded';
    case Failed = 'failed';
    case TimedOut = 'timed_out';
    case Cancelled = 'cancelled';
}
