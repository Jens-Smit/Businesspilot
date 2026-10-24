<?php

namespace App\Tests\Unit;

use App\Entity\SupportMessage;
use App\Entity\SupportTicket;
use App\Enum\SupportMessageDirection;
use App\Enum\SupportMessageStatus;
use App\Repository\SupportKnowledgeRepository;
use App\Repository\SupportMessageRepository;
use App\Service\Support\SupportReplyGenerator;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Agent\Execution\Execution;
use Symfony\AI\Agent\Execution\Update\Result;
use Symfony\AI\Platform\Result\TextResult;

#[AllowMockObjectsWithoutExpectations]
final class SupportReplyGeneratorTest extends TestCase
{
    private AgentInterface&MockObject $agent;
    private SupportMessageRepository&MockObject $messages;
    private SupportKnowledgeRepository&MockObject $knowledge;

    protected function setUp(): void
    {
        $this->agent = $this->createMock(AgentInterface::class);
        $this->messages = $this->createMock(SupportMessageRepository::class);
        $this->knowledge = $this->createMock(SupportKnowledgeRepository::class);
        $this->knowledge->method('findPinned')->willReturn([]);
        $this->messages->method('findThread')->willReturn([]);
    }

    /** Fuehrt den Callback aus und verpackt die Antwort in eine echte Execution. */
    private function willAnswer(string $content): void
    {
        $this->agent->method('call')->willReturnCallback(
            function () use ($content): Execution {
                return new Execution(static function () use ($content): \Generator {
                    yield new Result(new TextResult($content));
                });
            }
        );
    }

    private function generator(): SupportReplyGenerator
    {
        return new SupportReplyGenerator($this->agent, $this->knowledge, $this->messages, 'GastroOS', 'Testperson');
    }

    private function ticket(): SupportTicket
    {
        $ticket = new SupportTicket();
        $ticket->subject = 'Drucker druckt nicht';
        $ticket->requesterEmail = 'kunde@example.com';

        return $ticket;
    }

    private function inbound(): SupportMessage
    {
        $message = new SupportMessage();
        $message->ticket = $this->ticket();
        $message->direction = SupportMessageDirection::Inbound;
        $message->status = SupportMessageStatus::Received;
        $message->subject = 'Drucker druckt nicht';
        $message->body = 'Unser Belegdrucker druckt seit heute nicht mehr.';
        $message->fromAddress = 'kunde@example.com';
        $message->messageId = 'abc123';

        return $message;
    }

    public function testGenerateReplyCreatesPendingApprovalDraft(): void
    {
        $inbound = $this->inbound();
        $this->willAnswer('{"body":"Der Drucker muss neu gestartet werden."}');

        $draft = $this->generator()->generateReply($inbound->ticket, $inbound);

        self::assertSame(SupportMessageStatus::PendingApproval, $draft->status);
        self::assertSame(SupportMessageDirection::Outbound, $draft->direction);
        self::assertSame('Re: Drucker druckt nicht', $draft->subject);
        self::assertSame('kunde@example.com', $draft->toAddress);
        self::assertSame('abc123', $draft->inReplyTo);
        self::assertTrue($draft->aiGenerated);
        self::assertStringContainsString('Der Drucker muss neu gestartet werden.', $draft->body);
        self::assertStringContainsString('Mit freundlichen', $draft->body);
    }

    public function testGenerateReplyFallsBackToTicketRequester(): void
    {
        $inbound = $this->inbound();
        $inbound->fromAddress = null;
        $this->messages->method('findLatestInbound')->willReturn($inbound);
        $this->willAnswer('{"body":"Antwort."}');

        $draft = $this->generator()->generateReply($inbound->ticket);

        self::assertSame('kunde@example.com', $draft->toAddress);
    }

    public function testGenerateReplyThrowsOnEmptyAiBody(): void
    {
        $this->willAnswer('{"body":""}');
        $inbound = $this->inbound();

        $this->expectException(\RuntimeException::class);
        $this->generator()->generateReply($inbound->ticket, $inbound);
    }
}
