<?php

namespace App\Tests\Unit;

use App\Entity\EmailMessage;
use App\Enum\MailDirection;
use App\Enum\MailStatus;
use App\Enum\MailType;
use App\Service\Ai\DraftCorrector;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\TestCase;
use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Agent\Execution\Execution;
use Symfony\AI\Agent\Execution\Update\Result;
use Symfony\AI\Platform\Result\TextResult;

#[AllowMockObjectsWithoutExpectations]
final class DraftCorrectorTest extends TestCase
{
    private AgentInterface&MockObject $agent;

    protected function setUp(): void
    {
        $this->agent = $this->createMock(AgentInterface::class);
    }

    /** Führt den Callback aus und verpackt die Antwort in eine echte Execution. */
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

    private function corrector(): DraftCorrector
    {
        return new DraftCorrector($this->agent);
    }

    private function draft(string $body = 'Hallo, das ist ein Test entwurf.'): EmailMessage
    {
        $mail = new EmailMessage();
        $mail->direction = MailDirection::Outbound;
        $mail->status = MailStatus::Draft;
        $mail->type = MailType::Manual;
        $mail->subject = 'Betreff';
        $mail->toAddress = 'kunde@example.com';
        $mail->body = $body;

        return $mail;
    }

    public function testCorrectRewritesSubjectAndBody(): void
    {
        $this->willAnswer('{"subject":"Korrigierter Betreff","body":"Korrigierter Text."}');

        $draft = $this->draft();
        $result = $this->corrector()->correct($draft);

        self::assertSame('Korrigierter Betreff', $result->subject);
        self::assertSame('Korrigierter Text.', $result->body);
    }

    public function testCorrectKeepsSubjectIfAiReturnsEmpty(): void
    {
        $this->willAnswer('{"subject":"","body":"Besserer Text."}');

        $draft = $this->draft();
        $result = $this->corrector()->correct($draft);

        self::assertSame('Betreff', $result->subject);
        self::assertSame('Besserer Text.', $result->body);
    }

    public function testCorrectThrowsOnEmptyBody(): void
    {
        $this->willAnswer('{"subject":"x","body":""}');

        $this->expectException(\RuntimeException::class);
        $this->corrector()->correct($this->draft());
    }

    public function testCorrectRejectsNonDraft(): void
    {
        $mail = $this->draft();
        $mail->status = MailStatus::Sent;

        $this->expectException(\LogicException::class);
        $this->corrector()->correct($mail);
    }
}
