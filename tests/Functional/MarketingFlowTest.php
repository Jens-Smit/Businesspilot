<?php

namespace App\Tests\Functional;

use App\Entity\MarketingPost;
use App\Entity\MarketingTopic;
use App\Enum\MarketingChannel;
use App\Enum\MarketingPostStatus;
use App\Repository\MarketingPostRepository;
use App\Repository\MarketingTopicRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

final class MarketingFlowTest extends WebTestCase
{
    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->followRedirects(true);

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

    private function csrf(string $name, int $id): string
    {
        $manager = static::getContainer()->get('security.csrf.token_manager');
        \assert($manager instanceof CsrfTokenManagerInterface);

        return $manager->getToken($name.$id)->getValue();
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
        $this->client->request('POST', '/marketing/post/'.$postId.'/approve', [
            '_token' => $this->csrf('marketing_approve', $postId),
            'plannedAt' => $plannedAt,
        ]);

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

        $this->client->request('POST', '/marketing/post/'.$postId.'/approve', [
            '_token' => $this->csrf('marketing_approve', $postId),
            'plannedAt' => '2020-01-01T09:00',
        ]);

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

    public function testRetryKeepsApprovedPostUnchanged(): void
    {
        $em = static::getContainer()->get('doctrine')->getManager();
        $topic = $this->topic();
        $post = $this->post($topic);
        $post->status = MarketingPostStatus::Approved;
        $post->plannedAt = new \DateTimeImmutable('+2 days');
        $em->persist($topic);
        $em->persist($post);
        $em->flush();
        $postId = $post->id;
        \assert(null !== $postId);

        $this->client->request('POST', '/marketing/post/'.$postId.'/retry', [
            '_token' => $this->csrf('marketing_retry', $postId),
        ]);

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

        $this->client->request('POST', '/marketing/post/'.$postId.'/delete', [
            '_token' => $this->csrf('marketing_delete', $postId),
        ]);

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

        $this->client->request('POST', '/marketing/topic/'.$topicId.'/delete', [
            '_token' => $this->csrf('marketing_topic_delete', $topicId),
        ]);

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
