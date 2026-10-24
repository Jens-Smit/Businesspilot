<?php

namespace App\Tests\Unit;

use App\Entity\MarketingPost;
use App\Service\Marketing\BlogPublisher;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

#[AllowMockObjectsWithoutExpectations]
final class BlogPublisherTest extends TestCase
{
    private HttpClientInterface&MockObject $http;

    /** @var list<string> */
    private array $requestedUrls = [];

    protected function setUp(): void
    {
        $this->http = $this->createMock(HttpClientInterface::class);
        $this->requestedUrls = [];
    }

    private function publisher(string $email = 'autor@jenssmit.de', string $password = 'geheim'): BlogPublisher
    {
        return new BlogPublisher(
            $this->http,
            $email,
            $password,
            'GastroOS',
            'https://jenssmit.de/blog/{slug}',
            sys_get_temp_dir(),
        );
    }

    private function post(): MarketingPost
    {
        $post = new MarketingPost();
        $post->title = 'Dienstplan ohne Chaos';
        $post->content = '<h2>Problem</h2><p>GastroOS loest das Dienstplan-Chaos.</p>';

        return $post;
    }

    /**
     * @param array<string, array{code?:int, body?:string, data?:array<int|string, mixed>}> $endpoints
     */
    private function apiRespondsWith(array $endpoints): void
    {
        $this->http->method('request')->willReturnCallback(
            function (string $method, string $url) use ($endpoints): ResponseInterface {
                $this->requestedUrls[] = $method.' '.$url;
                $config = $endpoints[$url] ?? [];

                $response = $this->createMock(ResponseInterface::class);
                $response->method('getStatusCode')->willReturn($config['code'] ?? 200);
                if (\array_key_exists('data', $config)) {
                    $response->method('toArray')->willReturn($config['data']);
                }
                if (\array_key_exists('body', $config)) {
                    $response->method('getContent')->willReturn($config['body']);
                }

                return $response;
            }
        );
    }

    public function testPublishCreatesPostAndReturnsUrl(): void
    {
        $this->apiRespondsWith([
            '/api/login' => ['code' => 200],
            '/api/categories' => ['code' => 200, 'data' => [['id' => 3, 'name' => 'GastroOS'], ['id' => 9, 'name' => 'Allgemein']]],
            '/api/posts' => ['code' => 201, 'data' => ['id' => 7, 'slug' => 'dienstplan-ohne-chaos']],
        ]);

        $result = $this->publisher()->publish($this->post());

        self::assertSame(7, $result['id']);
        self::assertSame('https://jenssmit.de/blog/dienstplan-ohne-chaos', $result['url']);
        self::assertSame(['POST /api/login', 'GET /api/categories', 'POST /api/posts'], $this->requestedUrls);
    }

    public function testPublishThrowsWhenNotConfigured(): void
    {
        $this->http->expects(self::never())->method('request');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('nicht konfiguriert');
        $this->publisher('', '')->publish($this->post());
    }

    public function testPublishThrowsOnLoginFailure(): void
    {
        $this->apiRespondsWith([
            '/api/login' => ['code' => 401, 'body' => '{"error":"Ungueltige Zugangsdaten"}'],
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Blog-Login fehlgeschlagen');
        $this->publisher()->publish($this->post());
    }

    public function testPublishThrowsWhenPostCreationFails(): void
    {
        $this->apiRespondsWith([
            '/api/login' => ['code' => 200],
            '/api/categories' => ['code' => 200, 'data' => [['id' => 3, 'name' => 'GastroOS']]],
            '/api/posts' => ['code' => 500, 'body' => 'Serverfehler'],
        ]);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('nicht angelegt');
        $this->publisher()->publish($this->post());
    }
}
