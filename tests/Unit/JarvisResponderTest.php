<?php

namespace App\Tests\Unit;

use App\Service\Ai\JarvisResponder;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Agent\Execution\Execution;
use Symfony\AI\Agent\Execution\Update\Result;
use Symfony\AI\Platform\Message\MessageBag;
use Symfony\AI\Platform\Result\TextResult;

#[AllowMockObjectsWithoutExpectations]
final class JarvisResponderTest extends TestCase
{
    private AgentInterface&MockObject $agent;

    protected function setUp(): void
    {
        $this->agent = $this->createMock(AgentInterface::class);
    }

    private function execution(string $text): Execution
    {
        return new Execution(static function () use ($text): \Generator {
            yield new Result(new TextResult($text));
        });
    }

    public function testAskReturnsTrimmedAnswerAndPassesQuestion(): void
    {
        $captured = null;
        $this->agent->expects(self::once())
            ->method('call')
            ->willReturnCallback(function (MessageBag $bag) use (&$captured): Execution {
                $captured = $bag;

                return $this->execution("  Hallo, ich bin Jarvis. \n");
            });

        $answer = (new JarvisResponder($this->agent))->ask('Wie viele Kunden habe ich?');

        self::assertSame('Hallo, ich bin Jarvis.', $answer);
        self::assertNotNull($captured);
        $userMessage = $captured->getUserMessage();
        self::assertNotNull($userMessage);
        self::assertStringContainsString('Wie viele Kunden habe ich?', (string) $userMessage->asText());
    }

    public function testAskRejectsEmptyQuestion(): void
    {
        $this->agent->expects(self::never())->method('call');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Bitte stelle eine Frage');

        (new JarvisResponder($this->agent))->ask('   ');
    }

    public function testAskWrapsAgentErrors(): void
    {
        $this->agent->method('call')->willThrowException(new \RuntimeException('API down'));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('nicht erreichbar');

        (new JarvisResponder($this->agent))->ask('Hallo');
    }
}
