<?php

namespace App\\Tests\\Functional;

use App\\Entity\\EmailMessage;
use App\\Enum\\MailDirection;
use App\\Enum\\MailStatus;
use App\\Enum\\MailType;
use App\\Repository\\EmailMessageRepository;
use App\\Tests\\Support\\AuthenticatedClientTrait;
use Symfony\\Bundle\\FrameworkBundle\\KernelBrowser;
use Symfony\\Bundle\\FrameworkBundle\\Test\\WebTestCase;

/**
 * E2E: Beim Lesen einer eingegangenen E-Mail gibt es die Option,
 * eine KI-Antwort zu generieren – auch ohne Kunden-Zuordnung.
 */
final class MailReplyTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->followRedirects(true);
        $this->loginTestUser($this->client);

        $repo = static::getContainer()->get(EmailMessageRepository::class);
        $repo->createQueryBuilder('m')->delete()->getQuery()->execute();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
    }

    public function testInboundMailShowsAiReplyButtonWithoutCustomer(): void
    {
        $mail = new EmailMessage();
        $mail->direction = MailDirection::Inbound;
        $mail->status = MailStatus::Received;
        $mail->type = MailType::Reply;
        $mail->subject = 'Anfrage';
        $mail->fromAddress = 'kunde@example.com';
        $mail->body = 'Interessiert an einer Demo.';

        $em = static::getContainer()->get('doctrine')->getManager();
        $em->persist($mail);
        $em->flush();

        $crawler = $this->client->request('GET', '/mails/'.$mail->id);

        self::assertResponseIsSuccessful();
        self::assertGreaterThan(0, $crawler->selectButton('Antwort mit KI entwerfen')->count(), 'KI-Antwort-Option muss sichtbar sein, auch ohne Kunden-Zuordnung.');
    }

    public function testAiReplyCreatesDraft(): void
    {

        $mail = new EmailMessage();
        $mail->direction = MailDirection::Inbound;
        $mail->status = MailStatus::Received;
        $mail->type = MailType::Reply;
        $mail->subject = 'Anfrage';
        $mail->fromAddress = 'kunde@example.com';
        $mail->body = 'Interessiert an einer Demo.';

        $em = static::getContainer()->get('doctrine')->getManager();
        $em->persist($mail);
        $em->flush();

        $crawler = $this->client->request('GET', '/mails/'.$mail->id);
        $form = $crawler->selectButton('Leere Antwort')->form();
        $this->client->submit($form);

        self::assertResponseIsSuccessful();

        $drafts = static::getContainer()->get(EmailMessageRepository::class)
            ->createQueryBuilder('m')->where('m.status = :status')->setParameter('status', MailStatus::Draft->value)
            ->getQuery()->getResult();
        self::assertCount(1, $drafts);
        self::assertSame('Re: Anfrage', $drafts[0]->subject);
        self::assertSame('kunde@example.com', $drafts[0]->toAddress);
    }
}
