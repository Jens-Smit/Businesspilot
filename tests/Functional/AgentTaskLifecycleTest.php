<?php

namespace App\Tests\Functional;

use App\Entity\AgentTask;
use App\Entity\Meeting;
use App\Enum\AgentTaskStatus;
use App\Message\ExecuteAgentTaskMessage;
use App\Repository\AgentTaskRepository;
use App\Repository\MeetingRepository;
use App\Service\Agent\AgentDispatcher;
use App\Service\Meeting\MeetingService;
use App\Tests\Support\AuthenticatedClientTrait;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\NullLogger;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Messenger\Envelope;
use Symfony\Component\Messenger\MessageBus;
use Symfony\Component\Messenger\Stamp\DelayStamp;
use Symfony\Component\Messenger\Stamp\StampInterface;
use Symfony\Component\Messenger\Transport\TransportInterface;

/**
 * Task-Lifecycle: Plan -> Tasks anlegen -> Dispatch -> Handler-Ausfuehrung
 * mit gemockter Runtime (keine kostenpflichtigen Modellaufrufe in Tests).
 */
final class AgentTaskLifecycleTest extends KernelTestCase
{
    use AuthenticatedClientTrait;

    public function testPlanCreateDispatchAndExecute(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $em = $container->get(EntityManagerInterface::class);
        $user = $this->createTestUser($em);

        $meetingService = $container->get(MeetingService::class);
        $meeting = $meetingService->create($user, 'Lifecycle-Test '.uniqid(), 'Vertriebsprozess prüfen');
        $meetingService->start($meeting);

        // Spy-Bus: Dispatch wird aufgezeichnet, ohne den echten Transport zu belasten
        $spyBus = new SpyMessageBus();

        $registry = $container->get(\App\Service\Agent\AgentRegistry::class);
        $registry->ensureDefaults();

        $dispatcher = new AgentDispatcher(
            $registry,
            $container->get(AgentTaskRepository::class),
            $em,
            $spyBus,
            $container->get(\App\Service\Agent\MeetingBudgets::class),
        );

        // 1. Plan anlegen: zwei parallele Tasks, einer abhaengig
        $tasks = $dispatcher->createTasks($meeting, [
            ['key' => 'audit', 'agent' => 'analyst', 'title' => 'Prozess prüfen', 'instructions' => 'Prüfe den Prozess.', 'depends_on' => []],
            ['key' => 'numbers', 'agent' => 'analyst', 'title' => 'Kennzahlen', 'instructions' => 'Analysiere Kennzahlen.', 'depends_on' => []],
            ['key' => 'summary', 'agent' => 'analyst', 'title' => 'Zusammenfassung', 'instructions' => 'Fasse zusammen.', 'depends_on' => ['audit', 'numbers']],
        ]);

        self::assertCount(3, $tasks);
        self::assertSame(AgentTaskStatus::Planned, $tasks[0]->status);

        // 2. Dispatch: nur die unabhaengigen Tasks werden queued
        $dispatchedCount = $dispatcher->dispatchReady($meeting);
        self::assertSame(2, $dispatchedCount);
        self::assertCount(2, $spyBus->messages);
        self::assertInstanceOf(ExecuteAgentTaskMessage::class, $spyBus->messages[0]);
        self::assertNotContains('summary', array_map(static fn ($t) => $t->taskKey, array_filter($tasks, static fn ($t) => AgentTaskStatus::Queued === $t->status)));

        // 3. Handler mit gemockter Runtime ausfuehren
        $runtime = new class('analyst') implements \App\Service\Agent\AgentRuntimeInterface {
            public function __construct(private readonly string $expectedKey)
            {
            }

            public function execute(string $agentKey, string $system, string $user): string
            {
                if ($agentKey !== $this->expectedKey) {
                    throw new \RuntimeException('Unexpected agent: '.$agentKey);
                }

                return 'Ergebnis der Analyse';
            }
        };

        $handler = new \App\Messenger\Handler\ExecuteAgentTaskMessageHandler(
            $spyBus,
            $container->get(AgentTaskRepository::class),
            $container->get(EntityManagerInterface::class),
            $runtime,
            $dispatcher,
            $container->get(\App\Service\Meeting\ContextBuilder::class),
            $meetingService,
            $container->get(\App\Service\Agent\MeetingBudgets::class),
            new NullLogger(),
        );

        $queued = array_values(array_filter($tasks, static fn ($t) => AgentTaskStatus::Queued === $t->status));
        foreach ($queued as $task) {
            $handler(new ExecuteAgentTaskMessage((int) $task->id));
        }

        // Idempotenz: erneuter Aufruf darf nichts veraendern (Task ist completed)
        $completedId = $queued[0]->id;
        $handler(new ExecuteAgentTaskMessage((int) $completedId));

        $taskRepo = $container->get(AgentTaskRepository::class);
        $audit = $taskRepo->findOneBy(['meeting' => $meeting, 'taskKey' => 'audit']);
        self::assertSame(AgentTaskStatus::Completed, $audit->status);
        self::assertSame('Ergebnis der Analyse', $audit->result);

        // Nach Abschluss beider Vorgaenger wird der abhaengige Task dispatched
        $numbers = $taskRepo->findOneBy(['meeting' => $meeting, 'taskKey' => 'numbers']);
        $handler(new ExecuteAgentTaskMessage((int) $numbers->id));

        $summary = $taskRepo->findOneBy(['meeting' => $meeting, 'taskKey' => 'summary']);
        self::assertSame(AgentTaskStatus::Queued, $summary->status, 'Abhängiger Task muss nach Abschluss seiner Vorgänger queued sein.');
        self::assertContains($summary->id, array_map(static fn ($m) => $m->taskId, $spyBus->messages));

        // 4. Letzten Task abschliessen -> Aggregation wird angestossen
        $handler(new ExecuteAgentTaskMessage((int) $summary->id));

        self::assertInstanceOf(
            \App\Message\AggregateMeetingMessage::class,
            $spyBus->messages[\count($spyBus->messages) - 1],
            'Nach Abschluss aller Tasks muss die Aggregation dispatcht werden.',
        );
    }

    public function testParallelBudgetLimitsDispatch(): void
    {
        self::bootKernel();
        $container = static::getContainer();
        $em = $container->get(EntityManagerInterface::class);
        $user = $this->createTestUser($em);

        $meetingService = $container->get(MeetingService::class);
        $meeting = $meetingService->create($user, 'Budget-Test '.uniqid(), 'Ziel');
        $meetingService->start($meeting);

        $spyBus = new SpyMessageBus();
        $registry = $container->get(\App\Service\Agent\AgentRegistry::class);
        $registry->ensureDefaults();

        $dispatcher = new AgentDispatcher(
            $registry,
            $container->get(AgentTaskRepository::class),
            $em,
            $spyBus,
            $container->get(\App\Service\Agent\MeetingBudgets::class),
        );

        $plan = [];
        for ($i = 0; $i < 5; ++$i) {
            $plan[] = ['key' => 't'.$i, 'agent' => 'analyst', 'title' => 'Task '.$i, 'instructions' => 'I', 'depends_on' => []];
        }
        $dispatcher->createTasks($meeting, $plan);

        // Limit: app.meeting_max_parallel_tasks = 3
        self::assertSame(3, $dispatcher->dispatchReady($meeting));
        self::assertCount(3, $spyBus->messages);
    }

    private function createTestUser(EntityManagerInterface $em): \App\Entity\User
    {
        $user = new \App\Entity\User();
        $user->email = 'task-test-'.uniqid().'@example.com';
        $user->name = 'Tasktester';
        $user->password = 'not-a-real-hash';
        $em->persist($user);
        $em->flush();

        return $user;
    }
}

/** Bus-Spy: zeichnet Dispatches auf, ohne den echten Transport zu belasten. */
final class SpyMessageBus extends MessageBus
{
    /** @var list<object> */
    public array $messages = [];

    public function dispatch(object $message, array $stamps = []): Envelope
    {
        $this->messages[] = $message;

        return new Envelope($message);
    }
}
