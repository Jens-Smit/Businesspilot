<?php

namespace App\Service\Agent;

use App\Entity\AgentTask;
use App\Entity\Meeting;
use App\Enum\AgentTaskStatus;
use App\Message\ExecuteAgentTaskMessage;
use App\Repository\AgentTaskRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Messenger\MessageBusInterface;

/**
 * Legt Tasks aus einem validierten Plan an und stellt ausfuehrbare Tasks
 * in die Queue (Status-Wechsel planned -> queued -> Message an den Worker).
 * Abhaengige Tasks starten erst nach erfolgreichem Abschluss ihrer Vorgaenger.
 */
final class AgentDispatcher
{
    public function __construct(
        private readonly AgentRegistry $registry,
        private readonly AgentTaskRepository $tasks,
        private readonly EntityManagerInterface $em,
        private readonly MessageBusInterface $bus,
        private readonly MeetingBudgets $budgets,
    ) {
    }

    /**
     * @param list<array{key: string, agent: string, title: string, instructions: string, depends_on: list<string>}> $plan
     *
     * @return list<AgentTask>
     */
    public function createTasks(Meeting $meeting, array $plan): array
    {
        $this->registry->ensureDefaults();

        $created = [];
        $byKey = [];
        foreach ($plan as $entry) {
            $profile = $this->registry->getProfile($entry['agent']);
            if (null === $profile) {
                throw new \InvalidArgumentException(sprintf('Agent "%s" ist deaktiviert oder unbekannt.', $entry['agent']));
            }

            $task = new AgentTask();
            $task->meeting = $meeting;
            $task->agent = $profile;
            $task->taskKey = $entry['key'];
            $task->title = $entry['title'];
            $task->instructions = $entry['instructions'];
            $task->status = AgentTaskStatus::Planned;
            $task->executionKey = sprintf('%d:%s', $meeting->id, $entry['key']);

            $this->em->persist($task);
            $created[] = $task;
            $byKey[$entry['key']] = $task;
        }

        foreach ($plan as $entry) {
            foreach ($entry['depends_on'] as $dep) {
                $byKey[$entry['key']]->addDependency($byKey[$dep]);
            }
        }

        $this->em->flush();

        return $created;
    }

    /**
     * Stellt alle aktuell ausfuehrbaren Tasks des Meetings in die Queue.
     * Paralleles Budget: hoechstens app.meeting_max_parallel_tasks laufende/queued
     * Tasks pro Meeting.
     */
    public function dispatchReady(Meeting $meeting): int
    {
        $dispatched = 0;
        $freeSlots = $this->budgets->freeSlots((int) $meeting->id);
        if ($freeSlots < 1) {
            return 0;
        }

        foreach ($this->tasks->findBy(['meeting' => $meeting], ['createdAt' => 'ASC']) as $task) {
            if (AgentTaskStatus::Planned !== $task->status) {
                continue;
            }
            if (!$this->dependenciesSatisfied($task)) {
                continue;
            }
            if ($dispatched >= $freeSlots) {
                break;
            }

            $task->status = AgentTaskStatus::Queued;
            $this->em->flush();
            $this->bus->dispatch(new ExecuteAgentTaskMessage((int) $task->id));
            ++$dispatched;
        }

        return $dispatched;
    }

    /**
     * Offene (nicht abgeschlossene) Tasks des Meetings; Grundlage fuer die
     * Aggregations-Entscheidung.
     *
     * @return list<AgentTask>
     */
    public function openTasks(Meeting $meeting): array
    {
        $open = [];
        foreach ($this->tasks->findBy(['meeting' => $meeting]) as $task) {
            if (!$task->status->isFinished()) {
                $open[] = $task;
            }
        }

        return $open;
    }

    public function dependenciesSatisfied(AgentTask $task): bool
    {
        foreach ($task->getDependencies() as $dependency) {
            if (AgentTaskStatus::Completed !== $dependency->status) {
                return false;
            }
        }

        return true;
    }
}
