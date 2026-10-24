<?php

namespace App\Tests\Unit;

use App\Entity\MarketingPost;
use App\Entity\MarketingTopic;
use App\Enum\MarketingChannel;
use App\Enum\MarketingPostStatus;
use App\Repository\SupportKnowledgeRepository;
use App\Service\Marketing\ImageGenerator;
use App\Service\Marketing\MarketingContentGenerator;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Agent\Execution\Execution;
use Symfony\AI\Agent\Execution\Update\Result;
use Symfony\AI\Platform\Result\TextResult;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

#[AllowMockObjectsWithoutExpectations]
final class MarketingContentGeneratorTest extends TestCase
{
    private AgentInterface&MockObject $agent;
    private SupportKnowledgeRepository&MockObject $knowledge;
    private HttpClientInterface&MockObject $http;
    private EntityManagerInterface&MockObject $em;
    private string $projectDir = '';
    private int $flushes = 0;

    protected function setUp(): void
    {
        $this->agent = $this->createMock(AgentInterface::class);
        $this->knowledge = $this->createMock(SupportKnowledgeRepository::class);
        $this->knowledge->method('findPinned')->willReturn([]);
        $this->http = $this->createMock(HttpClientInterface::class);
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->em->method('flush')->willReturnCallback(function (): void {
            ++$this->flushes;
        });
        $this->flushes = 0;
        $this->projectDir = sys_get_temp_dir().'/leadpilot-mc-test-'.uniqid();
    }

    protected function tearDown(): void
    {
        $marketingDir = $this->projectDir.'/public/uploads/marketing';
        if (is_dir($marketingDir)) {
            foreach (glob($marketingDir.'/*') ?: [] as $file) {
                @unlink($file);
            }
            @rmdir($marketingDir);
        }
        @rmdir($this->projectDir.'/public/uploads');
        @rmdir($this->projectDir.'/public');
        @rmdir($this->projectDir);
        $this->projectDir = '';
    }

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

    private function generator(): MarketingContentGenerator
    {
        return new MarketingContentGenerator(
            $this->agent,
            $this->knowledge,
            new ImageGenerator($this->http, $this->projectDir),
            $this->em,
            'GastroOS',
            'https://app.visiongastro.de',
        );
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

    private function imageResponse(int $code, string $type, string $content): ResponseInterface&MockObject
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn($code);
        $response->method('getHeaders')->willReturn(['content-type' => [$type]]);
        $response->method('getContent')->willReturn($content);

        return $response;
    }

    public function testCreatePostCreatesBlogDraftWithImage(): void
    {
        $this->willAnswer('{"title":"Dienstplan ohne Chaos","html":"<h2>Problem</h2><p>GastroOS loest das Dienstplan-Chaos.</p>","image_prompt":"A calm restaurant manager reviewing a digital staff schedule on a tablet."}');
        $this->http->method('request')->willReturn($this->imageResponse(200, 'image/jpeg', str_repeat('x', 2048)));

        $post = $this->generator()->createPost($this->topic(), MarketingChannel::Blog);

        self::assertSame(MarketingChannel::Blog, $post->channel);
        self::assertSame(MarketingPostStatus::Draft, $post->status);
        self::assertSame('Dienstplan ohne Chaos', $post->title);
        self::assertStringContainsString('<h2>', $post->content);
        self::assertSame('A calm restaurant manager reviewing a digital staff schedule on a tablet.', $post->imagePrompt);
        self::assertNotNull($post->imageUrl);
        self::assertStringStartsWith('uploads/marketing/', (string) $post->imageUrl);
        self::assertFileExists($this->projectDir.'/public/'.(string) $post->imageUrl);
        self::assertSame(1, $this->flushes);
    }

    public function testCreatePostCreatesLinkedInDraftWithoutImageOnImageError(): void
    {
        $this->willAnswer('{"text":"Dienstplan-Chaos kennt jeder. GastroOS loest das. #Gastro #Dienstplan","image_prompt":""}');
        $this->http->method('request')->willReturn($this->imageResponse(500, 'text/html', 'Fehler'));

        $post = $this->generator()->createPost($this->topic(), MarketingChannel::Linkedin);

        self::assertSame(MarketingChannel::Linkedin, $post->channel);
        self::assertSame(MarketingPostStatus::Draft, $post->status);
        self::assertSame('LinkedIn: Dienstplan-Chaos beenden', $post->title);
        self::assertStringContainsString('#Dienstplan', $post->content);
        self::assertSame('Dienstplan-Chaos beenden', $post->imagePrompt);
        self::assertNull($post->imageUrl);
    }

    public function testRefineUpdatesDraftContent(): void
    {
        $post = new MarketingPost();
        $post->topic = $this->topic();
        $post->channel = MarketingChannel::Blog;
        $post->title = 'Alter Titel';
        $post->content = '<p>Alter Inhalt.</p>';
        $post->imagePrompt = 'old visual';

        $this->willAnswer('{"title":"Neuer Titel","html":"<p>Neuer Inhalt.</p>","image_prompt":"new visual"}');

        $this->generator()->refine($post, 'Bitte kuerzer formulieren.');

        self::assertSame('Neuer Titel', $post->title);
        self::assertSame('<p>Neuer Inhalt.</p>', $post->content);
        self::assertSame('new visual', $post->imagePrompt);
        self::assertSame(1, $this->flushes);
    }
}
