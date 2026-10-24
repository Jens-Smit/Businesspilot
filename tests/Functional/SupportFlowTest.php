<?php

namespace App\\Tests\\Functional;

use App\\Entity\\SupportIssueDraft;
use App\\Entity\\SupportMessage;
use App\\Entity\\SupportTicket;
use App\\Enum\\SupportIssueStatus;
use App\\Enum\\SupportMessageDirection;
use App\\Enum\\SupportMessageStatus;
use App\\Enum\\SupportTicketStatus;
use App\\Repository\\SupportIssueDraftRepository;
use App\\Repository\\SupportMessageRepository;
use App\\Repository\\SupportTicketRepository;
use App\\Tests\\Support\\AuthenticatedClientTrait;
use Symfony\\Bundle\\FrameworkBundle\\KernelBrowser;
use Symfony\\Bundle\\FrameworkBundle\\Test\\WebTestCase;

final class SupportFlowTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;
    private string $previousFromAddress = '';

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->followRedirects(true);
        // Alle Routen liegen hinter der Login-Firewall, daher meldet sich der Testclient an.
        $this->loginTestUser($this->client);
        $this->previousFromAddress = (string) ($_SERVER['SUPPORT_MAIL_FROM_ADDRESS'] ?? '');

        $issues = static::getContainer()->get(SupportIssueDraftRepository::class);
        $issues->createQueryBuilder('d')->delete()->getQuery()->execute();
        $messages = static::getContainer()->get(SupportMessageRepository::class);
        $messages->createQueryBuilder('m')->delete()->getQuery()->execute();
        $tickets = static::getContainer()->get(SupportTicketRepository::class);
        $tickets->createQueryBuilder('t')->delete()->getQuery()->execute();
    }

    protected function tearDown(): void
    {
        // Test-Absender aus dem Versandtest zuruecksetzen (.env definiert SUPPORT_MAIL_FROM_ADDRESS leer)
        $_SERVER['SUPPORT_MAIL_FROM_ADDRESS'] = $this->previousFromAddress;
        $_ENV['SUPPORT_MAIL_FROM_ADDRESS'] = $this->previousFromAddress;
        parent::tearDown();
    }

    private function ticket(): SupportTicket
    {
        $ticket = new SupportTicket();
        $ticket->subject = 'Drucker druckt nicht';
        $ticket->requesterEmail = 'kunde@example.com';

        return $ticket;
    }

    private function pendingReply(SupportTicket $ticket): SupportMessage
    {
        $reply = new SupportMessage();
        $reply->ticket = $ticket;
        $reply->direction = SupportMessageDirection::Outbound;
        $reply->status = SupportMessageStatus::PendingApproval;
        $reply->subject = 'Re: Drucker druckt nicht';
        $reply->body = 'Bitte starten Sie den Drucker neu.';
        $reply->toAddress = 'kunde@example.com';

        return $reply;
    }

    private function issueDraft(SupportTicket $ticket): SupportIssueDraft
    {
        $draft = new SupportIssueDraft();
        $draft->ticket = $ticket;
        $draft->title = 'Belegdrucker druckt nicht';
        $draft->body = 'Schritte zum Nachvollziehen.';
        $draft->labels = ['bug', 'support'];
        $draft->issueType = 'bug';

        return $draft;
    }

    /**
     * Laedt die Seite und reicht das ueber die Action identifizierte Formular ab;
     * das CSRF-Token steht als Hidden-Feld im gerenderten Formular.
     */
    private function submitFormById(string $page, string $action): void
    {
        $crawler = $this->client->request('GET', $page);
        self::assertResponseIsSuccessful();
        $form = $crawler->filter('form[action="'.$action.'"]')->form();
        $this->client->submit($form);
    }

    public function testTicketShowMarksInboundAsRead(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $ticket = $this->ticket();
        $inbound = new SupportMessage();
        $inbound->ticket = $ticket;
        $inbound->direction = SupportMessageDirection::Inbound;
        $inbound->status = SupportMessageStatus::Received;
        $inbound->subject = 'Drucker druckt nicht';
        $inbound->body = 'Unser Belegdrucker druckt seit heute nicht mehr.';
        $inbound->fromAddress = 'kunde@example.com';
        $inbound->messageId = 'inbound-1';
        $em->persist($ticket);
        $em->persist($inbound);
        $em->flush();
        $messageId = $inbound->id;
        \\assert(null !== $messageId);

        $this->client->request('GET', '/support/ticket/'.$ticket->id);
        self::assertResponseIsSuccessful();

        $em->clear();
        $rows = static::getContainer()->get(SupportMessageRepository::class)
            ->createQueryBuilder('m')
            ->where('m.id = :id')
            ->setParameter('id', $messageId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $rows);
        self::assertNotNull($rows[0]->readAt);
    }

    public function testSendPendingReplyMarksItAsSent(): void
    {
        // In .env ist SUPPORT_MAIL_FROM_ADDRESS leer; der Versand benoetigt eine gueltige Absenderadresse.
        $_SERVER['SUPPORT_MAIL_FROM_ADDRESS'] = 'support@jenssmit.de';
        $_ENV['SUPPORT_MAIL_FROM_ADDRESS'] = 'support@jenssmit.de';

        $em = static::getContainer()->get('doctrine')->getManager();
        $ticket = $this->ticket();
        $reply = $this->pendingReply($ticket);
        $em->persist($ticket);
        $em->persist($reply);
        $em->flush();
        $replyId = $reply->id;
        \\assert(null !== $replyId);
        $ticketId = $ticket->id;
        \\assert(null !== $ticketId);

        $this->submitFormById('/support/ticket/'.$ticketId, '/support/reply/'.$replyId.'/send');
        self::assertResponseIsSuccessful();

        $em->clear();
        $rows = static::getContainer()->get(SupportMessageRepository::class)
            ->createQueryBuilder('m')
            ->where('m.id = :id')
            ->setParameter('id', $replyId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $rows);
        self::assertSame(SupportMessageStatus::Sent, $rows[0]->status);
        self::assertNotNull($rows[0]->sentAt);
        self::assertNotNull($rows[0]->decidedAt);
        self::assertNotNull($rows[0]->messageId);
        self::assertSame('support@jenssmit.de', $rows[0]->fromAddress);

        $ticketRows = static::getContainer()->get(SupportTicketRepository::class)
            ->createQueryBuilder('t')
            ->where('t.id = :id')
            ->setParameter('id', $ticketId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $ticketRows);
        self::assertSame(SupportTicketStatus::WaitingForUser, $ticketRows[0]->status);
    }

    public function testIssueRejectFlow(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $ticket = $this->ticket();
        $draft = $this->issueDraft($ticket);
        $em->persist($ticket);
        $em->persist($draft);
        $em->flush();
        $draftId = $draft->id;
        \\assert(null !== $draftId);
        $ticketId = $ticket->id;
        \\assert(null !== $ticketId);

        $this->submitFormById('/support/ticket/'.$ticketId, '/support/issue/'.$draftId.'/reject');
        self::assertResponseIsSuccessful();

        $em->clear();
        $rows = static::getContainer()->get(SupportIssueDraftRepository::class)
            ->createQueryBuilder('d')
            ->where('d.id = :id')
            ->setParameter('id', $draftId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $rows);
        self::assertSame(SupportIssueStatus::Rejected, $rows[0]->status);
        self::assertNotNull($rows[0]->decidedAt);
    }

    public function testIssueCreateWithoutConfigurationKeepsDraftPending(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $ticket = $this->ticket();
        $draft = $this->issueDraft($ticket);
        $em->persist($ticket);
        $em->persist($draft);
        $em->flush();
        $draftId = $draft->id;
        \\assert(null !== $draftId);
        $ticketId = $ticket->id;
        \\assert(null !== $ticketId);

        // GITHUB_TOKEN ist in der Test-Umgebung leer: der Erstellungswurf schlaegt fehl, der Entwurf bleibt zur Freigabe liegen.
        $this->submitFormById('/support/ticket/'.$ticketId, '/support/issue/'.$draftId.'/create');
        self::assertResponseIsSuccessful();

        $em->clear();
        $rows = static::getContainer()->get(SupportIssueDraftRepository::class)
            ->createQueryBuilder('d')
            ->where('d.id = :id')
            ->setParameter('id', $draftId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $rows);
        self::assertSame(SupportIssueStatus::PendingApproval, $rows[0]->status);
        self::assertNull($rows[0]->githubNumber);
    }

    public function testFetchWithoutConfigurationShowsFlash(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $em->persist($this->ticket());
        $em->flush();

        $crawler = $this->client->request('GET', '/support');
        self::assertResponseIsSuccessful();
        $form = $crawler->filter('form[action="/support/fetch"]')->form();

        $result = $this->client->submit($form);

        self::assertResponseIsSuccessful();
        self::assertStringContainsString('nicht konfiguriert', $result->filter('body')->text());
    }
}
