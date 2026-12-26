<?php

namespace App\Tests\Unit;

use App\Entity\Meeting;
use App\Enum\MeetingMessageType;
use App\Repository\MeetingMessageRepository;
use App\Service\Meeting\ContextBuilder;
use App\Service\Meeting\ModeratorResponder;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Agent\Execution\Execution;
use Symfony\AI\Agent\Execution\Update\Result;
use Symfony\AI\Platform\Message\MessageBag;
use Symfony\AI\Platform\Result\TextResult;

#[AllowMockObjectsWithoutExpectations]
final class ModeratorResponderTest extends TestCase
{
    private AgentInterface&MockObject $agent;
    private MeetingMessageRepository&MockObject $messages;

    protected function setUp(): void
    {
        $this->agent = $this->createMock(AgentInterface::class);
        $this->messages = $this->createMock(MeetingMessageRepository::class);
    }

    public function testRespondReturnsTrimmedContentAndPassesContext(): void
    {
        $meeting = new Meeting();
        $meeting->title = 'Vertrieb';
        $meeting->goal = 'Prozess verbessern';

        $this->messages->method('findThread')->willReturn([]);

        $captured = null;
        $this->agent->method('call')->willReturnCallback(
            function (MessageBag $bag) use (&$captured): Execution {
                $captured = $bag;

                return new Execution(static function (): \Generator {
                    yield new Result(new TextResult("  Agenda … \n"));
                });
            }
        );

        $responder = new ModeratorResponder($this->agent, new ContextBuilder($this->messages));
        $content = $responder->respond($meeting);

        self::assertSame('Agenda …', $content);
        self::assertNotNull($captured);
        $userMessage = $captured->getUserMessage();
        self::assertNotNull($userMessage);
        self::assertStringContainsString('Ziel: Prozess verbessern', (string) $userMessage->asText());
    }

    public function testContextIncludesRecentMessages(): void
    {
        $meeting = new Meeting();
        $meeting->title = 'Kickoff';
        $meeting->goal = 'Ziel klären';

        $message = new \App\Entity\MeetingMessage();
        $message->messageType = MeetingMessageType::User;
        $message->content = 'Bitte analysiert die letzten Kampagnen.';

        $repository = $this->createConfiguredMock(MeetingMessageRepository::class, [
            'findThread' => [$message],
        ]);

        $context = (new ContextBuilder($repository))->build($meeting);

        self::assertStringContainsString('Ziel klären', $context);
        self::assertStringContainsString('Bitte analysiert die letzten Kampagnen.', $context);
    }
}
