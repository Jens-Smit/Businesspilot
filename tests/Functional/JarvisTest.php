<?php

namespace App\Tests\Functional;

use App\Tests\Support\AuthenticatedClientTrait;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class JarvisTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
    }

    public function testDashboardShowsJarvisAndAllAreasWithSingleMailEntry(): void
    {
        $this->loginTestUser($this->client);

        $crawler = $this->client->request('GET', '/');
        self::assertResponseIsSuccessful();

        self::assertCount(1, $crawler->filter('[data-jarvis]'));
        $content = (string) $this->client->getResponse()->getContent();
        foreach (['Jarvis', 'Vertrieb', 'Support', 'Marketing', 'Team'] as $label) {
            self::assertStringContainsString($label, $content);
        }

        $mailLinks = $crawler->filter('aside a[href*="/mails"]');
        self::assertCount(1, $mailLinks, 'Die Sidebar soll genau einen E-Mail-Eintrag haben.');
        self::assertStringContainsString('Posteingang (E-Mail)', $mailLinks->text());
    }

    public function testMailPagesOfferAllFunctionsAsTabs(): void
    {
        $this->loginTestUser($this->client);

        $crawler = $this->client->request('GET', '/mails');
        self::assertResponseIsSuccessful();

        $tabs = $crawler->filter('nav[aria-label="E-Mail-Bereiche"] a');
        self::assertCount(5, $tabs);
        self::assertSame(
            ['Posteingang', 'Entwürfe', 'Gesendet', 'Neue E-Mail', 'Vorlagen'],
            $tabs->each(static fn ($node) => $node->text()),
        );
        self::assertCount(1, $crawler->filter('aside a[href*="/mails"]'));
    }

    public function testAskRequiresLogin(): void
    {
        $this->client->request('POST', '/jarvis/ask', ['message' => 'Hallo']);

        self::assertSame(302, $this->client->getResponse()->getStatusCode());
        self::assertStringContainsString('/login', (string) $this->client->getResponse()->headers->get('Location'));
    }

    public function testAskRejectsMissingCsrfToken(): void
    {
        $this->loginTestUser($this->client);

        $this->client->request('POST', '/jarvis/ask', ['message' => 'Hallo']);

        self::assertSame(403, $this->client->getResponse()->getStatusCode());
    }

    public function testAskRejectsEmptyMessage(): void
    {
        $this->loginTestUser($this->client);
        $token = $this->jarvisToken();

        $this->client->request('POST', '/jarvis/ask', ['_token' => $token, 'message' => '']);

        self::assertSame(422, $this->client->getResponse()->getStatusCode());
        $data = json_decode((string) $this->client->getResponse()->getContent(), true);
        self::assertStringContainsString('Frage', (string) ($data['error'] ?? ''));
    }

    public function testAskRejectsInvalidAudioFormat(): void
    {
        $this->loginTestUser($this->client);
        $token = $this->jarvisToken();

        $path = tempnam(sys_get_temp_dir(), 'jarvis');
        file_put_contents((string) $path, 'not audio');
        $upload = new UploadedFile((string) $path, 'aufnahme.txt', 'text/plain', null, true);

        $this->client->request('POST', '/jarvis/ask', ['_token' => $token], ['audio' => $upload]);

        self::assertSame(415, $this->client->getResponse()->getStatusCode());
        @unlink((string) $path);
    }

    private function jarvisToken(): string
    {
        $crawler = $this->client->request('GET', '/');

        return (string) $crawler->filter('[data-jarvis]')->attr('data-jarvis-token');
    }
}
