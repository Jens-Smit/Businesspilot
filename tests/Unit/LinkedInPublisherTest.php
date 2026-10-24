<?php

namespace App\Tests\Unit;

use App\Entity\MarketingPost;
use App\Enum\MarketingChannel;
use App\Service\Marketing\LinkedInPublisher;
use App\Service\Marketing\LinkedInTokenStore;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

#[AllowMockObjectsWithoutExpectations]
final class LinkedInPublisherTest extends TestCase
{
    private HttpClientInterface&MockObject $http;
    private HttpClientInterface&MockObject $authHttp;
    private string $projectDir = '';

    protected function setUp(): void
    {
        $this->http = $this->createMock(HttpClientInterface::class);
        $this->authHttp = $this->createMock(HttpClientInterface::class);
        $this->projectDir = sys_get_temp_dir().'/leadpilot-li-test-'.uniqid();
        mkdir($this->projectDir, 0777, true);
    }

    protected function tearDown(): void
    {
        @unlink($this->projectDir.'/var/marketing_linkedin.json');
        @rmdir($this->projectDir.'/var');
        @rmdir($this->projectDir);
        $this->projectDir = '';
    }

    /**
     * @param array{personUrn?:string, accessToken?:string, refreshToken?:string, clientId?:string, clientSecret?:string} $config
     */
    private function publisher(array $config = []): LinkedInPublisher
    {
        return new LinkedInPublisher(
            $this->http,
            $this->authHttp,
            new LinkedInTokenStore($this->projectDir),
            $config['clientId'] ?? 'client-id',
            $config['clientSecret'] ?? 'client-secret',
            $config['accessToken'] ?? '',
            $config['refreshToken'] ?? '',
            $config['personUrn'] ?? '',
            $this->projectDir,
        );
    }

    private function post(): MarketingPost
    {
        $post = new MarketingPost();
        $post->channel = MarketingChannel::Linkedin;
        $post->title = 'Dienstplan ohne Chaos';
        $post->content = 'Dienstplan-Chaos kennt jeder Gastronom. #Gastro #Dienstplan';

        return $post;
    }

    public function testIsConfiguredRequiresPersonUrnAndAnyToken(): void
    {
        self::assertFalse($this->publisher()->isConfigured());
        self::assertFalse($this->publisher(['accessToken' => 'tok'])->isConfigured());
        self::assertTrue($this->publisher(['personUrn' => 'urn:li:person:abc', 'accessToken' => 'tok'])->isConfigured());
        self::assertTrue($this->publisher(['personUrn' => 'urn:li:person:abc', 'refreshToken' => 'ref'])->isConfigured());
    }

    public function testPublishThrowsWhenNotConfigured(): void
    {
        $this->http->expects(self::never())->method('request');
        $this->authHttp->expects(self::never())->method('request');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('nicht konfiguriert');
        $this->publisher()->publish($this->post());
    }

    public function testPublishCreatesPostAndReturnsUrnFromLocationHeader(): void
    {
        /** @var list<mixed> $payloads */
        $payloads = [];
        $this->http->method('request')->willReturnCallback(
            function (string $method, string $url, array $options) use (&$payloads): ResponseInterface {
                $payloads[] = $options['json'] ?? null;

                $response = $this->createMock(ResponseInterface::class);
                $response->method('getStatusCode')->willReturn(201);
                $response->method('getInfo')->willReturnCallback(
                    static fn (string $key): array => 'response_headers' === $key ? ['location' => ['urn:li:share:987']] : []
                );

                return $response;
            }
        );

        $urn = $this->publisher(['personUrn' => 'urn:li:person:abc', 'accessToken' => 'tok'])->publish($this->post());

        self::assertSame('urn:li:share:987', $urn);
        self::assertCount(1, $payloads);
        $payload = $payloads[0];
        self::assertSame('urn:li:person:abc', $payload['author']);
        self::assertStringContainsString('Dienstplan-Chaos', (string) $payload['commentary']);
    }
}
