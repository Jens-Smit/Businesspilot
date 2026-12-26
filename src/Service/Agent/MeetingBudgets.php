<?php

namespace App\Service\Agent;

use App\Entity\AgentTask;
use App\Enum\AgentTaskStatus;
use App\Repository\AgentRunRepository;
use App\Repository\AgentTaskRepository;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Serverseitig erzwungene Autonomie-Budgets fuer Meetings.
 * Guards: parallele Tasks pro Meeting, Ausfuehrungsversuche pro Task.
 */
final class MeetingBudgets
{
    public function __construct(
        private readonly AgentTaskRepository $tasks,
        private readonly AgentRunRepository $runs,
        #[Autowire('%app.meeting_max_parallel_tasks%')]
        private readonly int $maxParallelTasks,
        #[Autowire('%app.meeting_max_runs_per_task%')]
        private readonly int $maxRunsPerTask,
    ) {
    }

    /** Freie Parallel-Slots: Limit minus laufender Tasks des Meetings. */
    public function freeSlots(int $meetingId): int
    {
        $running = $this->tasks->count(['meeting' => $meetingId, 'status' => AgentTaskStatus::Running]);
        $queued = $this->tasks->count(['meeting' => $meetingId, 'status' => AgentTaskStatus::Queued]);

        return max(0, $this->maxParallelTasks - $running - $queued);
    }

    public function maxRunsPerTask(): int
    {
        return $this->maxRunsPerTask;
    }

    /** Budget fuer weitere Versuche dieses Tasks aufgebraucht? */
    public function taskExhausted(AgentTask $task): bool
    {
        $count = $this->runs->count(['task' => $task]);

        return $count >= $this->maxRunsPerTask;
    }
}
