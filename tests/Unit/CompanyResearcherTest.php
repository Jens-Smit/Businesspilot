<?php

namespace App\Tests\Unit;

use App\Entity\Customer;
use App\Service\Ai\CompanyResearcher;
use App\Service\Lead\LeadScorer;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\AI\Agent\AgentInterface;
use Symfony\AI\Agent\Execution\Execution;
use Symfony\AI\Agent\Execution\Update\Result;
use Symfony\AI\Platform\Result\TextResult;

#[AllowMockObjectsWithoutExpectations]
final class CompanyResearcherTest extends TestCase
{
    private AgentInterface&MockObject $agent;

    protected function setUp(): void
    {
        $this->agent = $this->createMock(AgentInterface::class);
    }

    private function researcher(): CompanyResearcher
    {
        return new CompanyResearcher($this->agent, new LeadScorer());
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

    private function customer(): Customer
    {
        $c = new Customer();
        $c->company = 'Testgasthof';
        $c->city = 'Lübeck';

        return $c;
    }

    public function testFillsOnlyOpenFields(): void
    {
        $c = $this->customer();
        $c->phone = '0451 123456'; // bereits vorhanden -> darf nicht überschrieben werden

        $this->willAnswer('{"contactName":"Erika Mustermann","phone":"999","employeeCount":12,"seats":40,"digitalizationRate":35}');

        $updated = $this->researcher()->researchAndFill($c);

        self::assertContains('contactName', $updated);
        self::assertNotContains('phone', $updated);
        self::assertSame('Erika Mustermann', $c->contactName);
        self::assertSame('0451 123456', $c->phone);
        self::assertSame(12, $c->employeeCount);
        self::assertSame(40, $c->seats);
        self::assertSame(35, $c->digitalizationRate);
        self::assertGreaterThan(0, $c->leadScore, 'Lead-Score muss nach Recherche neu berechnet werden.');
    }

    public function testReturnsEmptyWhenNoGaps(): void
    {
        $c = $this->customer();
        $c->contactName = 'Erika Mustermann';
        $c->contactEmail = 'info@testgasthof.de';
        $c->phone = '0451 123456';
        $c->website = 'https://testgasthof.de';
        $c->industry = 'Restaurant';
        $c->employeeCount = 10;
        $c->seats = 50;
        $c->digitalizationRate = 40;
        $c->description = 'Klassisches Restaurant.';

        $updated = $this->researcher()->researchAndFill($c);

        self::assertSame([], $updated);
    }

    public function testNullValuesAreIgnored(): void
    {
        $c = $this->customer();
        $this->willAnswer('{"contactName":null,"phone":"null","website":null}');

        $updated = $this->researcher()->researchAndFill($c);

        self::assertSame([], $updated);
        self::assertNull($c->contactName);
    }

    public function testFillsContactEmail(): void
    {
        $c = $this->customer();
        $this->willAnswer('{"contactName":"Max Chef","contactEmail":"info@testgasthof.de"}');

        $updated = $this->researcher()->researchAndFill($c);

        self::assertContains('contactEmail', $updated);
        self::assertSame('info@testgasthof.de', $c->contactEmail);
    }

    public function testInvalidEmailIsRejected(): void
    {
        $c = $this->customer();
        $this->willAnswer('{"contactEmail":"keine-echte-email"}');

        $updated = $this->researcher()->researchAndFill($c);

        self::assertNotContains('contactEmail', $updated);
        self::assertNull($c->contactEmail);
    }

    public function testHasGaps(): void
    {
        $c = $this->customer();
        self::assertTrue($this->researcher()->hasGaps($c));

        $c->contactName = 'Erika Mustermann';
        $c->contactEmail = 'info@testgasthof.de';
        $c->phone = '0451 123456';
        $c->website = 'https://testgasthof.de';
        $c->industry = 'Restaurant';
        $c->employeeCount = 10;
        $c->seats = 50;
        $c->digitalizationRate = 40;
        $c->description = 'Klassisches Restaurant.';
        self::assertFalse($this->researcher()->hasGaps($c));
    }

    public function testWebsiteGetsHttpsPrefix(): void
    {
        $c = $this->customer();
        $this->willAnswer('{"website":"testgasthof.de"}');

        $updated = $this->researcher()->researchAndFill($c);

        self::assertContains('website', $updated);
        self::assertSame('https://testgasthof.de', $c->website);
    }
}
