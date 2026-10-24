<?php

namespace App\Tests\Unit;

use App\Entity\SupportIssueDraft;
use App\Entity\SupportMessage;
use App\Entity\SupportTicket;
use App\Enum\SupportIssueStatus;
use App\Enum\SupportMessageDirection;
use App\Enum\SupportMessageStatus;
use App\Enum\SupportPriority;
use App\Enum\SupportTicketStatus;
use App\Repository\SupportIssueDraftRepository;
use App\Repository\SupportKnowledgeRepository;
use App\Repository\SupportMessageRepository;
use App\Service\Support\SupportReplyGenerator;
use App\Service\Support\SupportTriage;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Agent\Execution\Execution;
use Symfony\AI\Agent\Execution\Update\Result;
use Symfony\AI\Platform\Result\TextResult;

#[AllowMockObjectsWithoutExpectations]
final class SupportTriageTest extends TestCase
{
    private AgentInterface&MockObject $agent;
    private AgentInterface&MockObject $replyAgent;
    private SupportKnowledgeRepository&MockObject $knowledge;
    private SupportMessageRepository&MockObject $messages;
    private SupportIssueDraftRepository&MockObject $issues;
    private EntityManagerInterface&MockObject $em;
    private LoggerInterface&MockObject $logger;

    /** @var list<SupportMessage> */
    private array $replies = [];

    /** @var list<SupportIssueDraft> */
    private array $issueDrafts = [];

    private int $flushes = 0;

    protected function setUp(): void
    {
        $this->agent = $this->createMock(AgentInterface::class);
        $this->replyAgent = $this->createMock(AgentInterface::class);
        $this->knowledge = $this->createMock(SupportKnowledgeRepository::class);
        $this->knowledge->method('findPinned')->willReturn([]);
        $this->messages = $this->createMock(SupportMessageRepository::class);
        $this->messages->method('findThread')->willReturn([]);
        $this->issues = $this->createMock(SupportIssueDraftRepository::class);
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->logger = $this->createMock(LoggerInterface::class);

        $this->em->method('persist')->willReturnCallback(function (object $entity): void {
            if ($entity instanceof SupportMessage) {
                $this->replies[] = $entity;
            } elseif ($entity instanceof SupportIssueDraft) {
                $this->issueDrafts[] = $entity;
            }
        });
        $this->em->method('flush')->willReturnCallback(function (): void {
            ++$this->flushes;
        });
        $this->replies = [];
        $this->issueDrafts = [];
        $this->flushes = 0;
    }

    /** Fuehrt den Callback aus und verpackt die Antwort in eine echte Execution. */
    private function willAnswer(AgentInterface&MockObject $agent, string $content): void
    {
        $agent->method('call')->willReturnCallback(
            function () use ($content): Execution {
                return new Execution(static function () use ($content): \Generator {
                    yield new Result(new TextResult($content));
                });
            }
        );
    }

    private function triage(): SupportTriage
    {
        $generator = new SupportReplyGenerator($this->replyAgent, $this->knowledge, $this->messages, 'GastroOS', 'Support-Signatur');

        return new SupportTriage($this->agent, $generator, $this->messages, $this->issues, $this->em, $this->logger);
    }

    private function inbound(): SupportMessage
    {
        $ticket = new SupportTicket();
        $ticket->subject = 'Login nicht moeglich';
        $ticket->requesterEmail = 'kunde@example.com';

        $message = new SupportMessage();
        $message->ticket = $ticket;
        $message->direction = SupportMessageDirection::Inbound;
        $message->status = SupportMessageStatus::Received;
        $message->subject = 'Login nicht moeglich';
        $message->body = 'Ich kann mich seit dem Update nicht mehr einloggen.';
        $message->fromAddress = 'kunde@example.com';
        $message->messageId = 'inbound-1';

        return $message;
    }

    public function testProcessClassifiesTicketAndCreatesReplyDraft(): void
    {
        $inbound = $this->inbound();
        $ticket = $inbound->ticket;
        $this->messages->method('findLatestInbound')->willReturn($inbound);
        $this->messages->method('hasPendingReply')->willReturn(false);
        $this->issues->method('hasPending')->willReturn(false);
        $this->willAnswer($this->agent, '{"category":"Zugang/Passwort","priority":"high","summary":"Kunde kann sich nicht einloggen.","needs_issue":false}');
        $this->willAnswer($this->replyAgent, '{"body":"Bitte setzen Sie das Passwort zurueck."}');

        $this->triage()->process($ticket);

        self::assertSame('Zugang/Passwort', $ticket->aiCategory);
        self::assertSame('Kunde kann sich nicht einloggen.', $ticket->aiSummary);
        self::assertSame(SupportPriority::High, $ticket->priority);
        self::assertSame(SupportTicketStatus::AwaitingApproval, $ticket->status);
        self::assertSame([], $this->issueDrafts);
        self::assertCount(1, $this->replies);
        $reply = $this->replies[0];
        self::assertSame(SupportMessageStatus::PendingApproval, $reply->status);
        self::assertSame('Re: Login nicht moeglich', $reply->subject);
        self::assertTrue($reply->aiGenerated);
        self::assertSame('kunde@example.com', $reply->toAddress);
        self::assertSame(1, $this->flushes);
    }

    public function testProcessCreatesBugIssueDraft(): void
    {
        $inbound = $this->inbound();
        $ticket = $inbound->ticket;
        $ticket->subject = 'Tischplan bleibt leer';
        $inbound->subject = 'Tischplan bleibt leer';
        $this->messages->method('findLatestInbound')->willReturn($inbound);
        $this->messages->method('hasPendingReply')->willReturn(false);
        $this->issues->method('hasPending')->willReturn(false);
        $this->willAnswer($this->agent, '{"category":"Reservierung","priority":"normal","summary":"Tischplan bleibt leer.","needs_issue":true,"issue_type":"bug","issue_title":"Tischplan laedt nicht","issue_body":"Der Tischplan bleibt nach dem Oeffnen leer."}');
        $this->willAnswer($this->replyAgent, '{"body":"Wir leiten das an die Entwicklung weiter."}');

        $this->triage()->process($ticket);

        self::assertCount(1, $this->issueDrafts);
        $draft = $this->issueDrafts[0];
        self::assertSame('Tischplan laedt nicht', $draft->title);
        self::assertSame('bug', $draft->issueType);
        self::assertSame(['bug', 'support'], $draft->labels);
        self::assertSame(SupportIssueStatus::PendingApproval, $draft->status);
        self::assertSame($ticket, $draft->ticket);
        self::assertStringContainsString('### Fehlermeldung', $draft->body);
        self::assertStringContainsString('Der Tischplan bleibt nach dem Oeffnen leer.', $draft->body);
        self::assertStringContainsString('### Ursprüngliche Anfrage', $draft->body);
        self::assertStringContainsString('- Absender: kunde@example.com', $draft->body);
        self::assertCount(1, $this->replies);
    }

    public function testProcessCreatesImprovementIssueDraft(): void
    {
        $inbound = $this->inbound();
        $ticket = $inbound->ticket;
        $ticket->subject = 'Dienstplan wuensche';
        $inbound->subject = 'Dienstplan wuensche';
        $this->messages->method('findLatestInbound')->willReturn($inbound);
        $this->messages->method('hasPendingReply')->willReturn(false);
        $this->issues->method('hasPending')->willReturn(false);
        $this->willAnswer($this->agent, '{"category":"Dienstplan","priority":"low","summary":"Wunsch nach Drag-and-drop.","needs_issue":true,"issue_type":"improvement","issue_title":"Dienstplan per Drag-and-drop","issue_body":"Schichten per Drag-and-drop verschieben."}');
        $this->willAnswer($this->replyAgent, '{"body":"Wir nehmen das als Verbesserung auf."}');

        $this->triage()->process($ticket);

        self::assertCount(1, $this->issueDrafts);
        $draft = $this->issueDrafts[0];
        self::assertSame('improvement', $draft->issueType);
        self::assertSame(['enhancement', 'support'], $draft->labels);
        self::assertStringContainsString('### Verbesserungsvorschlag', $draft->body);
    }

    public function testProcessSkipsTicketWithoutInboundMessage(): void
    {
        $this->messages->method('findLatestInbound')->willReturn(null);
        $this->agent->expects(self::never())->method('call');
        $this->replyAgent->expects(self::never())->method('call');

        $ticket = new SupportTicket();
        $ticket->subject = 'Ohne Nachricht';
        $ticket->requesterEmail = 'kunde@example.com';
        $this->triage()->process($ticket);

        self::assertSame(SupportTicketStatus::New, $ticket->status);
        self::assertSame([], $this->replies);
        self::assertSame([], $this->issueDrafts);
        self::assertSame(0, $this->flushes);
    }
}
