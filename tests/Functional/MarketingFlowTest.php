<?php

namespace App\Tests\Functional;

use App\Entity\MarketingPost;
use App\Entity\MarketingTopic;
use App\Enum\MarketingChannel;
use App\Enum\MarketingPostStatus;
use App\Repository\MarketingPostRepository;
use App\Repository\MarketingTopicRepository;
use App\Tests\Support\AuthenticatedClientTrait;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MarketingFlowTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->followRedirects(true);
        $this->loginTestUser($this->client);

        $posts = static::getContainer()->get(MarketingPostRepository::class);
        $posts->createQueryBuilder('p')->delete()->getQuery()->execute();
        $topics = static::getContainer()->get(MarketingTopicRepository::class);
        $topics->createQueryBuilder('t')->delete()->getQuery()->execute();
    }

    private function topic(): MarketingTopic
    {
        $topic = new MarketingTopic();
        $topic->title = 'Dienstplan-Chaos beenden';
        $topic->description = 'Wie GastroOS Dienstplaene stabilisiert.';
        $topic->audience = 'Gastronomen';
        $topic->keywords = 'Dienstplan, Gastro';
        $topic->timing = 'Dienstag 09:00';

        return $topic;
    }

    private function post(MarketingTopic $topic): MarketingPost
    {
        $post = new MarketingPost();
        $post->topic = $topic;
        $post->channel = MarketingChannel::Blog;
        $post->title = 'Dienstplan ohne Chaos';
        $post->content = '<h2>Problem</h2><p>GastroOS loest das Dienstplan-Chaos.</p>';
        $post->imagePrompt = 'A calm restaurant manager reviewing a digital staff schedule.';

        return $post;
    }

    /**
     * Laedt die Seite und reicht das ueber die Action identifizierte Formular ab.
     * Das CSRF-Token steht als Hidden-Feld im gerenderten Formular und wird
     * automatisch mitgesendet; ein direkter Aufruf des Token-Managers ohne
     * aktive Anfrage waere ohne Session nicht moeglich.
     *
     * @param array<string, mixed> $fields
     */
    private function submitFormById(string $page, string $action, array $fields = []): void
    {
        $crawler = $this->client->request('GET', $page);
        self::assertResponseIsSuccessful();

        $form = $crawler->filter('form[action="'.$action.'"]')->form();
        foreach ($fields as $name => $value) {
            $form[$name] = $value;
        }

        $this->client->submit($form);
    }

    public function testDashboardShowsTopicAndChannelActions(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $em->persist($this->topic());
        $em->flush();

        $crawler = $this->client->request('GET', '/marketing');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Marketing Pilot');
        self::assertStringContainsString('Dienstplan-Chaos beenden', $crawler->filter('body')->text());
        self::assertGreaterThan(0, $crawler->selectButton('💼 LinkedIn-Post')->count());
        self::assertGreaterThan(0, $crawler->selectButton('📝 Blogpost')->count());
    }

    public function testApproveSchedulesPostForFutureDate(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $topic = $this->topic();
        $post = $this->post($topic);
        $em->persist($topic);
        $em->persist($post);
        $em->flush();
        $postId = $post->id;
        \assert(null !== $postId);

        $plannedAt = (new \DateTimeImmutable('+1 day'))->format('Y-m-d\TH:i');
        $this->submitFormById('/marketing/post/'.$postId, '/marketing/post/'.$postId.'/approve', ['plannedAt' => $plannedAt]);

        self::assertResponseIsSuccessful();

        $em->clear();
        $rows = static::getContainer()->get(MarketingPostRepository::class)
            ->createQueryBuilder('p')
            ->where('p.id = :id')
            ->setParameter('id', $postId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $rows);
        self::assertSame(MarketingPostStatus::Approved, $rows[0]->status);
        self::assertNotNull($rows[0]->plannedAt);
    }

    public function testApproveRejectsPastDate(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $topic = $this->topic();
        $post = $this->post($topic);
        $em->persist($topic);
        $em->persist($post);
        $em->flush();
        $postId = $post->id;
        \assert(null !== $postId);

        $this->submitFormById('/marketing/post/'.$postId, '/marketing/post/'.$postId.'/approve', ['plannedAt' => '2020-01-01T09:00']);

        self::assertResponseIsSuccessful();

        $em->clear();
        $rows = static::getContainer()->get(MarketingPostRepository::class)
            ->createQueryBuilder('p')
            ->where('p.id = :id')
            ->setParameter('id', $postId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $rows);
        self::assertSame(MarketingPostStatus::Draft, $rows[0]->status);
        self::assertNull($rows[0]->plannedAt);
    }

    public function testRetryOnFailedPostRecordsErrorAndKeepsStatus(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $topic = $this->topic();
        $post = $this->post($topic);
        $post->status = MarketingPostStatus::Failed;
        $post->errorMessage = 'Alte Fehlermeldung';
        $em->persist($topic);
        $em->persist($post);
        $em->flush();
        $postId = $post->id;
        \assert(null !== $postId);

        $this->submitFormById('/marketing/post/'.$postId, '/marketing/post/'.$postId.'/retry');

        self::assertResponseIsSuccessful();

        $em->clear();
        $rows = static::getContainer()->get(MarketingPostRepository::class)
            ->createQueryBuilder('p')
            ->where('p.id = :id')
            ->setParameter('id', $postId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $rows);
        self::assertSame(MarketingPostStatus::Failed, $rows[0]->status);
        self::assertNotNull($rows[0]->errorMessage);
    }

    public function testDeleteRemovesDraftPost(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $topic = $this->topic();
        $post = $this->post($topic);
        $em->persist($topic);
        $em->persist($post);
        $em->flush();
        $postId = $post->id;
        \assert(null !== $postId);

        $this->submitFormById('/marketing/post/'.$postId, '/marketing/post/'.$postId.'/delete');

        self::assertResponseIsSuccessful();

        $em->clear();
        $count = static::getContainer()->get(MarketingPostRepository::class)
            ->createQueryBuilder('p')
            ->select('count(p.id)')
            ->where('p.id = :id')
            ->setParameter('id', $postId)
            ->getQuery()
            ->getSingleScalarResult();
        self::assertSame(0, (int) $count);
    }

    public function testTopicWithExistingPostIsKept(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $topic = $this->topic();
        $post = $this->post($topic);
        $em->persist($topic);
        $em->persist($post);
        $em->flush();
        $topicId = $topic->id;
        \assert(null !== $topicId);

        $this->submitFormById('/marketing', '/marketing/topic/'.$topicId.'/delete');

        self::assertResponseIsSuccessful();

        $em->clear();
        $rows = static::getContainer()->get(MarketingTopicRepository::class)
            ->createQueryBuilder('t')
            ->where('t.id = :id')
            ->setParameter('id', $topicId)
            ->getQuery()
            ->getResult();
        self::assertCount(1, $rows);
    }
}
