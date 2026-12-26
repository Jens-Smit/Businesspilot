<?php

namespace App\Messenger\Handler;

use App\Entity\AgentRun;
use App\Entity\AgentTask;
use App\Enum\AgentRunStatus;
use App\Enum\AgentTaskStatus;
use App\Message\AggregateMeetingMessage;
use App\Message\ExecuteAgentTaskMessage;
use App\Repository\AgentTaskRepository;
use App\Service\Agent\AgentDispatcher;
use App\Service\Agent\MeetingBudgets;
use App\Service\Agent\AgentRuntimeInterface;
use App\Service\Meeting\ContextBuilder;
use App\Service\Meeting\MeetingService;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

/**
 * Fuehrt einen Agent-Task im Worker aus.
 *
 * Idempotenz: Nur Tasks im Status queued werden bearbeitet; der Wechsel auf
 * running erfolgt vor der Modellarbeit. Ein Retry erzeugt einen NEUEN
 * AgentRun, statt alte Ergebnisse zu ueberschreiben.
 */
#[AsMessageHandler]
final readonly class ExecuteAgentTaskMessageHandler
{
    public function __construct(
        private \Symfony\Component\Messenger\MessageBusInterface $bus,
        private AgentTaskRepository $tasks,
        private EntityManagerInterface $em,
        private AgentRuntimeInterface $runtime,
        private AgentDispatcher $dispatcher,
        private ContextBuilder $contextBuilder,
        private MeetingService $meetingService,
        private MeetingBudgets $budgets,
        private LoggerInterface $logger,
    ) {
    }

    public function __invoke(ExecuteAgentTaskMessage $message): void
    {
        $task = $this->tasks->find($message->taskId);
        if (!$task instanceof AgentTask) {
            $this->logger->warning('Ausfuehrungs-Nachricht für unbekannten Task verworfen.', ['taskId' => $message->taskId]);

            return;
        }

        // Idempotenz: Nur queued wird ausgefuehrt; laufende/abgeschlossene Tasks werden verworfen.
        if (AgentTaskStatus::Queued !== $task->status) {
            $this->logger->info('Task nicht (mehr) queued, Ausführung verworfen.', ['taskId' => $task->id, 'status' => $task->status->value]);

            return;
        }

        $meeting = $task->meeting;
        if ($meeting->isFinished()) {
            $task->status = AgentTaskStatus::Cancelled;
            $this->em->flush();
            $this->meetingService->record($meeting, 'task.cancelled', ['taskKey' => $task->taskKey]);

            return;
        }

        // Budget: Maximale Ausfuehrungsversuche pro Task
        if ($this->budgets->taskExhausted($task)) {
            $task->status = AgentTaskStatus::Failed;
            $task->error = sprintf('Budget erschöpft: maximal %d Ausführungsversuche pro Aufgabe.', $this->budgets->maxRunsPerTask());
            $this->em->flush();
            $this->meetingService->record($meeting, 'task.failed', ['taskKey' => $task->taskKey, 'reason' => 'budget_exhausted']);
            $this->dispatcher->dispatchReady($meeting);

            return;
        }

        // Atomarer Uebergang queued -> running
        $task->status = AgentTaskStatus::Running;
        $this->em->flush();

        $run = new AgentRun();
        $run->task = $task;
        $run->attempt = 1 + $this->countRuns($task);
        $version = $task->agent->activeVersion;
        $run->provider = $version->provider;
        $run->model = $version->model;
        $run->status = AgentRunStatus::Running;

        $this->em->persist($run);
        $this->em->flush();

        $this->meetingService->record($meeting, 'task.started', ['taskKey' => $task->taskKey, 'agent' => $task->agent->agentKey, 'runId' => $run->id]);

        try {
            $result = $this->runtime->execute(
                $task->agent->agentKey,
                sprintf("Aufgabe im Meeting \"%s\": %s\n\nZiel des Meetings: %s", $meeting->title, $task->instructions, $meeting->goal),
                $this->contextBuilder->build($meeting),
            );

            $task->result = $result;
            $task->status = AgentTaskStatus::Completed;
            $task->error = null;
            $run->status = AgentRunStatus::Succeeded;
            $run->finishedAt = new \DateTimeImmutable();

            $this->em->flush();
            $this->meetingService->record($meeting, 'task.completed', ['taskKey' => $task->taskKey, 'agent' => $task->agent->agentKey]);

            // Ergebnis als Beitrag im Teammeeting sichtbar machen
            $this->meetingService->postAgentMessage($meeting, $task->agent->agentKey, sprintf("Ergebnis [%s]:\n%s", $task->title, $result));
        } catch (\Throwable $e) {
            $task->status = AgentTaskStatus::Failed;
            $task->error = mb_substr($e->getMessage(), 0, 1000);
            $run->status = AgentRunStatus::Failed;
            $run->error = $task->error;
            $run->finishedAt = new \DateTimeImmutable();

            $this->em->flush();
            $this->meetingService->record($meeting, 'task.failed', ['taskKey' => $task->taskKey, 'agent' => $task->agent->agentKey]);

            $this->logger->error('Agent-Task fehlgeschlagen: '.$e->getMessage(), ['taskId' => $task->id, 'meetingId' => $meeting->id]);

            if (\App\Enum\MeetingStatus::Running === $meeting->status) {
                $this->meetingService->postSystemMessage($meeting, sprintf('Teilaufgabe "%s" ist fehlgeschlagen und kann über die Aufgabenübersicht wiederholt werden.', $task->title));
            }
        }

        // Abhaengige Tasks nachziehen
        $this->dispatcher->dispatchReady($meeting);

        // Sind alle Tasks abgeschlossen, wird die Aggregation angestossen
        if ([] === $this->dispatcher->openTasks($meeting)) {
            $this->bus->dispatch(new AggregateMeetingMessage((int) $meeting->id));
        }
    }

    private function countRuns(AgentTask $task): int
    {
        return (int) $this->em->createQuery('SELECT COUNT(r.id) FROM App\Entity\AgentRun r WHERE r.task = :task')
            ->setParameter('task', $task)
            ->getSingleScalarResult();
    }
}
