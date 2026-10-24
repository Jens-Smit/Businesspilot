<?php

namespace App\Tests\Unit;

use App\Entity\SupportKnowledge;
use App\Repository\SupportKnowledgeRepository;
use App\Service\Support\HelpKnowledgeSync;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

#[AllowMockObjectsWithoutExpectations]
final class HelpKnowledgeSyncTest extends TestCase
{
    private HttpClientInterface&MockObject $http;
    private EntityManagerInterface&MockObject $em;
    private SupportKnowledgeRepository&MockObject $knowledge;

    /** @var list<SupportKnowledge> */
    private array $persisted = [];

    /** @var list<SupportKnowledge> */
    private array $removed = [];

    protected function setUp(): void
    {
        $this->http = $this->createMock(HttpClientInterface::class);
        $this->em = $this->createMock(EntityManagerInterface::class);
        $this->knowledge = $this->createMock(SupportKnowledgeRepository::class);
        $this->persisted = [];
        $this->removed = [];

        $this->em->method('persist')->willReturnCallback(function (SupportKnowledge $entry): void {
            $this->persisted[] = $entry;
        });
        $this->em->method('remove')->willReturnCallback(function (SupportKnowledge $entry): void {
            $this->removed[] = $entry;
        });
    }

    private function sync(): HelpKnowledgeSync
    {
        return new HelpKnowledgeSync($this->http, $this->em, $this->knowledge, 'https://example.com/help-content.json');
    }

    private function helpResponse(int $code, string $json): void
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn($code);
        $response->method('getContent')->willReturn($json);
        $this->http->method('request')->willReturn($response);
    }

    public function testSyncCreatesEntriesAndRemovesObsoleteOnes(): void
    {
        $obsolete = new SupportKnowledge();
        $obsolete->source = SupportKnowledge::SOURCE_HELP_REPO;
        $obsolete->externalId = 'alt/g/9';
        $obsolete->title = 'Veralteter Eintrag';
        $obsolete->content = 'Alter Inhalt';

        $this->knowledge->method('findOneBy')->willReturn(null);
        $this->knowledge->method('findBySource')->willReturn([$obsolete]);

        $this->helpResponse(200, '{"contact":{"text":"GastroOS Support","responseTime":"Mo-Fr 9-18 Uhr"},"categories":[{"id":"reservierung","title":"Reservierung","guides":[{"title":"Tische verwalten","intro":"So geht es.","steps":["Tische oeffnen","Gaeste zuweisen"],"notes":[{"type":"warn","text":"Speichern nicht vergessen"}]}],"tables":[{"title":"Felder","columns":["Feld","Bedeutung"],"rows":[["Tisch","Nummer"]]}],"faqs":[{"q":"Wie aendere ich einen Tisch?","a":"Ueber den Menuepunkt Tische."}]}]}');

        $result = $this->sync()->sync();

        self::assertSame(4, $result['created']);
        self::assertSame(0, $result['updated']);
        self::assertSame(1, $result['removed']);
        self::assertSame([$obsolete], $this->removed);
        self::assertCount(4, $this->persisted);

        $contact = null;
        $guide = null;
        $table = null;
        $faq = null;
        foreach ($this->persisted as $entry) {
            $externalId = (string) $entry->externalId;
            if ('meta/contact' === $externalId) {
                $contact = $entry;
            } elseif ('reservierung/g/0' === $externalId) {
                $guide = $entry;
            } elseif ('reservierung/t/0' === $externalId) {
                $table = $entry;
            } elseif ('reservierung/f/0' === $externalId) {
                $faq = $entry;
            }
        }

        self::assertTrue($contact?->pinned ?? false);
        self::assertStringContainsString('GastroOS Support', $contact?->content ?? '');
        self::assertSame('Reservierung – Tische verwalten', $guide?->title ?? '');
        self::assertSame('Reservierung', $guide?->category ?? '');
        self::assertStringContainsString('1. Tische oeffnen', $guide?->content ?? '');
        self::assertStringContainsString('Achtung: Speichern nicht vergessen', $guide?->content ?? '');
        self::assertSame('Feld: Nummer', $table?->content ?? '');
        self::assertSame('Wie aendere ich einen Tisch?', $faq?->title ?? '');
        self::assertSame(SupportKnowledge::SOURCE_HELP_REPO, $faq?->source ?? '');
    }

    public function testSyncUpdatesExistingEntry(): void
    {
        $existing = new SupportKnowledge();
        $existing->source = SupportKnowledge::SOURCE_HELP_REPO;
        $existing->externalId = 'reservierung/g/0';
        $existing->title = 'Alter Titel';
        $existing->content = 'Alter Inhalt';

        $this->knowledge->method('findOneBy')->willReturnCallback(
            function (array $criteria) use ($existing): ?SupportKnowledge {
                return isset($criteria['externalId']) && 'reservierung/g/0' === $criteria['externalId'] ? $existing : null;
            }
        );
        $this->knowledge->method('findBySource')->willReturn([]);

        $this->helpResponse(200, '{"categories":[{"id":"reservierung","title":"Reservierung","guides":[{"title":"Tische verwalten","steps":["Tische oeffnen"]}]}]}');

        $result = $this->sync()->sync();

        self::assertSame(0, $result['created']);
        self::assertSame(1, $result['updated']);
        self::assertSame(0, $result['removed']);
        self::assertSame([$existing], $this->persisted);
        self::assertSame('Reservierung – Tische verwalten', $existing->title);
        self::assertStringContainsString('1. Tische oeffnen', $existing->content);
    }

    public function testSyncThrowsWhenHelpContentNotReachable(): void
    {
        $this->helpResponse(404, '');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('konnte nicht geladen werden');
        $this->sync()->sync();
    }
}
