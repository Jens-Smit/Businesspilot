<?php

namespace App\Tests\Unit;

use App\Entity\AgentTask;
use App\Entity\Meeting;
use App\Enum\AgentTaskStatus;
use App\Repository\AgentTaskRepository;
use App\Service\Agent\AgentRuntimeInterface;
use App\Service\Agent\ResultAggregator;
use App\Service\Meeting\MeetingMessagesInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

#[AllowMockObjectsWithoutExpectations]
final class ResultAggregatorTest extends TestCase
{
    private AgentRuntimeInterface&MockObject $runtime;
    private AgentTaskRepository&MockObject $tasks;
    private MeetingMessagesInterface&MockObject $meetingService;

    protected function setUp(): void
    {
        $this->runtime = $this->createMock(AgentRuntimeInterface::class);
        $this->tasks = $this->createMock(AgentTaskRepository::class);
        $this->meetingService = $this->createMock(MeetingMessagesInterface::class);
    }

    public function testAggregateRunsCriticThenModerator(): void
    {
        $meeting = new Meeting();

        $profile = new \App\Entity\AgentProfile();
        $profile->agentKey = 'analyst';

        $completed = new AgentTask();
        $completed->agent = $profile;
        $completed->status = AgentTaskStatus::Completed;
        $completed->result = 'Analyseergebnis A';

        $this->tasks->method('findBy')->willReturnCallback(static fn (array $criteria, ?array $orderBy = null) => [$completed]);

        $calls = [];
        $this->runtime->method('execute')->willReturnCallback(
            function (string $agentKey, string $system, string $user) use (&$calls): string {
                $calls[] = $agentKey;

                return 'critic' === $agentKey ? 'Kritik-Text' : 'Zusammenfassung-Text';
            },
        );

        $aggregator = new ResultAggregator($this->runtime, $this->tasks, $this->meetingService);
        $summary = $aggregator->aggregate($meeting);

        self::assertSame('Zusammenfassung-Text', $summary);
        self::assertSame(['critic', 'moderator'], $calls, 'Critic muss vor dem Moderator laufen.');

        // Critique wird als eigener Beitrag dokumentiert
        $this->meetingService->expects(self::never())->method('postAgentMessage');
    }

    public function testOpenTasksDetectsUnfinishedWork(): void
    {
        $running = new AgentTask();
        $running->status = AgentTaskStatus::Running;
        $done = new AgentTask();
        $done->status = AgentTaskStatus::Completed;
        $failed = new AgentTask();
        $failed->status = AgentTaskStatus::Failed;

        $this->tasks->method('findBy')->willReturn([$running, $done, $failed]);

        $aggregator = new ResultAggregator($this->runtime, $this->tasks, $this->meetingService);

        self::assertSame([$running], $aggregator->openTasks(new Meeting()));
    }
}
