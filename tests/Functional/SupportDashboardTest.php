<?php

namespace App\\Tests\\Functional;

use App\\Entity\\SupportMessage;
use App\\Entity\\SupportTicket;
use App\\Enum\\SupportMessageDirection;
use App\\Enum\\SupportMessageStatus;
use App\\Repository\\SupportMessageRepository;
use App\\Repository\\SupportTicketRepository;
use App\\Tests\\Support\\AuthenticatedClientTrait;
use Symfony\\Bundle\\FrameworkBundle\\KernelBrowser;
use Symfony\\Bundle\\FrameworkBundle\\Test\\WebTestCase;

final class SupportDashboardTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->followRedirects(true);
        $this->loginTestUser($this->client);

        $messages = static::getContainer()->get(SupportMessageRepository::class);
        $messages->createQueryBuilder('m')->delete()->getQuery()->execute();
        $tickets = static::getContainer()->get(SupportTicketRepository::class);
        $tickets->createQueryBuilder('t')->delete()->getQuery()->execute();
    }

    private function ticket(): SupportTicket
    {
        $ticket = new SupportTicket();
        $ticket->subject = 'Drucker druckt nicht';
        $ticket->requesterEmail = 'kunde@example.com';

        return $ticket;
    }

    public function testDashboardShowsTicketAndActions(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $em->persist($this->ticket());
        $em->flush();

        $crawler = $this->client->request('GET', '/support');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Support Pilot');
        self::assertStringContainsString('Drucker druckt nicht', $crawler->filter('body')->text());
        self::assertGreaterThan(0, $crawler->selectButton('📥 Support-Mails abrufen')->count());
    }

    public function testRejectPendingReplyFromTicketView(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $ticket = $this->ticket();
        $em->persist($ticket);

        $reply = new SupportMessage();
        $reply->ticket = $ticket;
        $reply->direction = SupportMessageDirection::Outbound;
        $reply->status = SupportMessageStatus::PendingApproval;
        $reply->subject = 'Re: Drucker druckt nicht';
        $reply->body = 'Bitte starten Sie den Drucker neu.';
        $reply->toAddress = 'kunde@example.com';
        $em->persist($reply);
        $em->flush();
        $replyId = $reply->id;

        $crawler = $this->client->request('GET', '/support/ticket/'.$ticket->id);
        self::assertResponseIsSuccessful();
        self::assertGreaterThan(0, $crawler->selectButton('Ablehnen')->count());

        $form = $crawler->selectButton('Ablehnen')->form();
        $this->client->submit($form);

        self::assertResponseIsSuccessful();

        $em->clear();
        $decision = static::getContainer()->get(SupportMessageRepository::class)
            ->createQueryBuilder('m')
            ->where('m.id = :id')
            ->setParameter('id', $replyId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $decision);
        self::assertSame(SupportMessageStatus::Rejected, $decision[0]->status);
        self::assertNotNull($decision[0]->decidedAt);
    }
}
