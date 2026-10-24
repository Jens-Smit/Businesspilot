<?php

namespace App\Tests\Unit;

use App\Entity\SupportMessage;
use App\Entity\SupportTicket;
use App\Enum\SupportMessageDirection;
use App\Enum\SupportMessageStatus;
use App\Enum\SupportTicketStatus;
use App\Service\Support\SupportMailSender;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[AllowMockObjectsWithoutExpectations]
final class SupportMailSenderTest extends TestCase
{
    private MailerInterface&MockObject $mailer;
    private EntityManagerInterface&MockObject $em;
    private ?Email $sent = null;

    protected function setUp(): void
    {
        $this->mailer = $this->createMock(MailerInterface::class);
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->sent = null;
    }

    private function sender(): SupportMailSender
    {
        return new SupportMailSender($this->mailer, $this->em, 'support@example.com', 'GastroOS Support');
    }

    private function pendingReply(): SupportMessage
    {
        $ticket = new SupportTicket();
        $ticket->subject = 'Frage zur Reservierung';
        $ticket->requesterEmail = 'kunde@example.com';

        $reply = new SupportMessage();
        $reply->ticket = $ticket;
        $reply->direction = SupportMessageDirection::Outbound;
        $reply->status = SupportMessageStatus::PendingApproval;
        $reply->subject = 'Re: Frage zur Reservierung';
        $reply->body = 'Guten Tag, die Reservierung finden Sie im Menuepunkt Tische.';
        $reply->toAddress = 'kunde@example.com';

        return $reply;
    }

    public function testSendUsesSupportTransportAndMarksReplyAsSent(): void
    {
        $reply = $this->pendingReply();
        $reply->ticket->status = SupportTicketStatus::New;

        $this->mailer->method('send')->willReturnCallback(function (Email $email): void { $this->sent = $email; });

        $this->sender()->send($reply);

        self::assertNotNull($this->sent);
        self::assertTrue($this->sent->getHeaders()->has('X-Transport'), 'Support-Mails muessen den X-Transport-Header setzen.');
        self::assertSame('support', (string) $this->sent->getHeaders()->get('X-Transport')?->getBody());
        self::assertStringContainsString('kunde@example.com', $this->sent->getHeaders()->get('To')?->toString() ?? '');
        self::assertStringContainsString('support@example.com', $this->sent->getHeaders()->get('From')?->toString() ?? '');
        self::assertTrue($this->sent->getHeaders()->has('Message-ID'));

        self::assertSame(SupportMessageStatus::Sent, $reply->status);
        self::assertNotNull($reply->sentAt);
        self::assertNotNull($reply->decidedAt);
        self::assertNotNull($reply->messageId);
        self::assertSame('support@example.com', $reply->fromAddress);
        self::assertSame(SupportTicketStatus::WaitingForUser, $reply->ticket->status);
    }

    public function testSendRejectsNonPendingReply(): void
    {
        $reply = $this->pendingReply();
        $reply->status = SupportMessageStatus::Received;

        $this->mailer->expects(self::never())->method('send');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Freigabe');
        $this->sender()->send($reply);
    }

    public function testSendRejectsInvalidRecipient(): void
    {
        $reply = $this->pendingReply();
        $reply->toAddress = 'keine-gueltige-mail';

        $this->mailer->expects(self::never())->method('send');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('ungültig');
        $this->sender()->send($reply);
    }
}
