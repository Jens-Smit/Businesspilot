<?php

namespace App\Tests\Unit;

use App\Entity\SupportIssueDraft;
use App\Entity\SupportTicket;
use App\Service\Support\GithubIssueCreator;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

#[AllowMockObjectsWithoutExpectations]
final class GithubIssueCreatorTest extends TestCase
{
    private HttpClientInterface&MockObject $http;

    protected function setUp(): void
    {
        $this->http = $this->createMock(HttpClientInterface::class);
    }

    private function creator(string $token = 'ghp_test', string $repo = 'Jens-Smit/GastroOS'): GithubIssueCreator
    {
        return new GithubIssueCreator($this->http, $token, $repo);
    }

    private function draft(): SupportIssueDraft
    {
        $ticket = new SupportTicket();
        $ticket->subject = 'Fehler';
        $ticket->requesterEmail = 'kunde@example.com';

        $draft = new SupportIssueDraft();
        $draft->ticket = $ticket;
        $draft->title = 'Belegdrucker druckt nicht';
        $draft->body = 'Schritte zum Nachvollziehen.';
        $draft->labels = ['bug', 'drucker'];
        $draft->issueType = 'bug';

        return $draft;
    }

    public function testCreateReturnsNumberAndUrl(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn(201);
        $response->method('toArray')->willReturn(['number' => 42, 'html_url' => 'https://github.com/Jens-Smit/GastroOS/issues/42']);
        $this->http->method('request')->willReturn($response);

        $result = $this->creator()->create($this->draft());

        self::assertSame(42, $result['number']);
        self::assertSame('https://github.com/Jens-Smit/GastroOS/issues/42', $result['url']);
    }

    public function testCreateThrowsWhenNotConfigured(): void
    {
        $this->http->expects(self::never())->method('request');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('nicht konfiguriert');
        $this->creator('', '')->create($this->draft());
    }

    public function testCreateThrowsOnHttpError(): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn(403);
        $response->method('getContent')->willReturn('{"message":"Forbidden"}');
        $this->http->method('request')->willReturn($response);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('nicht erstellt');
        $this->creator()->create($this->draft());
    }
}
