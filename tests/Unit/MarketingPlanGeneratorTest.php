<?php

namespace App\Tests\Unit;

use App\Entity\MarketingTopic;
use App\Repository\MarketingTopicRepository;
use App\Repository\SupportKnowledgeRepository;
use App\Service\Marketing\MarketingPlanGenerator;
use Doctrine\ORM\EntityManagerInterface;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Agent\Execution\Execution;
use Symfony\AI\Agent\Execution\Update\Result;
use Symfony\AI\Platform\Result\TextResult;

#[AllowMockObjectsWithoutExpectations]
final class MarketingPlanGeneratorTest extends TestCase
{
    private AgentInterface&MockObject $agent;
    private SupportKnowledgeRepository&MockObject $knowledge;
    private MarketingTopicRepository&MockObject $topics;
    private EntityManagerInterface&MockObject $em;

    /** @var list<MarketingTopic> */
    private array $persisted = [];

    /** @var list<MarketingTopic> */
    private array $removed = [];

    protected function setUp(): void
    {
        $this->agent = $this->createMock(AgentInterface::class);
        $this->knowledge = $this->createMock(SupportKnowledgeRepository::class);
        $this->topics = $this->createMock(MarketingTopicRepository::class);
        $this->em = $this->createMock(EntityManagerInterface::class);

        $this->knowledge->method('findPinned')->willReturn([]);
        $this->knowledge->method('findBy')->willReturn([]);
        $this->topics->method('findAll')->willReturn([]);

        $this->em->method('persist')->willReturnCallback(function (MarketingTopic $topic): void {
            $this->persisted[] = $topic;
        });
        $this->em->method('remove')->willReturnCallback(function (MarketingTopic $topic): void {
            $this->removed[] = $topic;
        });
    }

    /** Fuehrt den Callback aus und verpackt die Antwort in eine echte Execution. */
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

    private function generator(): MarketingPlanGenerator
    {
        return new MarketingPlanGenerator($this->agent, $this->knowledge, $this->topics, $this->em, 'GastroOS');
    }

    public function testGenerateReplacesOpenTopicsAndPersistsNewOnes(): void
    {
        $existing = new MarketingTopic();
        $existing->title = 'Alter offener Vorschlag';
        $existing->description = 'Wird beim Neuplanen ersetzt.';
        $this->topics->method('findUnused')->willReturn([$existing]);

        $this->willAnswer('{"topics":[{"title":"Dienstplan-Chaos beenden","description":"Wie GastroOS Dienstplaene stabilisiert.","audience":"Gastronomen","keywords":"Dienstplan, Gastro","timing":"Dienstag 09:00"},{"title":"No-Shows reduzieren","description":"Reservierungs-Management gegen No-Shows.","audience":"Restaurantbetreiber","keywords":"Reservierung, No-Show","timing":"Donnerstag 18:00"}]}');

        $created = $this->generator()->generate();

        self::assertSame(2, $created);
        self::assertSame([$existing], $this->removed);
        self::assertCount(2, $this->persisted);

        [$first, $second] = $this->persisted;
        self::assertSame('Dienstplan-Chaos beenden', $first->title);
        self::assertSame('Wie GastroOS Dienstplaene stabilisiert.', $first->description);
        self::assertSame('Gastronomen', $first->audience);
        self::assertSame('Dienstplan, Gastro', $first->keywords);
        self::assertSame('Dienstag 09:00', $first->timing);
        self::assertSame('No-Shows reduzieren', $second->title);
    }

    public function testGenerateSkipsEntriesWithoutDescription(): void
    {
        $this->topics->method('findUnused')->willReturn([]);

        $this->willAnswer('{"topics":[{"title":"Ohne Beschreibung"},{"title":"Gueltiger Vorschlag","description":"Beschreibung vorhanden."}]}');

        self::assertSame(1, $this->generator()->generate());
        self::assertCount(1, $this->persisted);
        self::assertSame('Gueltiger Vorschlag', $this->persisted[0]->title);
    }
}
