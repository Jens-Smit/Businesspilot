<?php

namespace App\\Tests\\Functional;

use App\\Entity\\Customer;
use App\\Enum\\LeadStatus;
use App\\Repository\\CustomerRepository;
use App\\Tests\\Support\\AuthenticatedClientTrait;
use Symfony\\Bundle\\FrameworkBundle\\KernelBrowser;
use Symfony\\Bundle\\FrameworkBundle\\Test\\WebTestCase;

/**
 * E2E: Die Lead-/Kundenübersicht zeigt pro Lead CTA-Buttons
 * (Anrufen, Akquise-Mail, Termin) und die Detailansicht hat den Recherche-Button.
 */
final class CustomerOverviewCtaTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->followRedirects(true);
        $this->loginTestUser($this->client);

        $repo = static::getContainer()->get(CustomerRepository::class);
        $repo->createQueryBuilder('c')->delete()->getQuery()->execute();
    }

    private function createCustomer(string $company): Customer
    {
        $c = new Customer();
        $c->company = $company;
        $c->city = 'Lübeck';
        $c->phone = '0451 987654';
        $c->contactEmail = 'kontakt@'.mb_strtolower(str_replace(' ', '', $company)).'.de';
        $c->status = LeadStatus::New;

        $em = static::getContainer()->get('doctrine')->getManager();
        $em->persist($c);
        $em->flush();

        return $c;
    }

    public function testOverviewShowsCtaButtonsPerLead(): void
    {
        $c = $this->createCustomer('Testgasthof CTA');

        $crawler = $this->client->request('GET', '/customers');

        self::assertResponseIsSuccessful();
        $row = $crawler->filter('tr:contains("Testgasthof CTA")');
        self::assertCount(1, $row);
        self::assertCount(1, $row->filter('a[href="tel:0451 987654"]'), 'Anrufen-CTA muss vorhanden sein.');
        self::assertCount(1, $row->filter('button[title="KI-Akquise-Entwurf erstellen"]'), 'Akquise-CTA muss vorhanden sein.');
        self::assertCount(1, $row->filter('a[title="Termin vereinbaren / Lead-Detail"]'), 'Termin-CTA muss vorhanden sein.');
        self::assertCount(1, $row->filter('button[title="Lead-Score neu berechnen"]'), 'Score-CTA muss vorhanden sein.');
        self::assertCount(1, $row->filter('button[title="KI-Recherche: Lücken im Lead füllen"]'), 'Recherche-CTA muss vorhanden sein.');
        // Icon-only: kein Button enthält sichtbaren Text
        foreach ($row->filter('button.btn-icon') as $btn) {
            self::assertEmpty(preg_replace('/[\\p{S}\\p{C}]/u', '', (string) $btn->textContent), 'CTA-Buttons müssen ohne Text (nur Icon) sein.');
        }
    }

    public function testNoPhoneHidesCallButton(): void
    {
        $c = $this->createCustomer('Ohne Telefon AG');
        $em = static::getContainer()->get('doctrine')->getManager();
        $c->phone = null;
        $em->flush();

        $crawler = $this->client->request('GET', '/customers');
        $row = $crawler->filter('tr:contains("Ohne Telefon AG")');

        self::assertCount(0, $row->filter('a[href^="tel:"]'), 'Ohne Telefonnummer darf kein Anrufen-CTA erscheinen.');
    }

    public function testDetailPageShowsResearchButton(): void
    {
        $c = $this->createCustomer('Recherche KG');

        $crawler = $this->client->request('GET', '/customers/'.$c->id);

        self::assertResponseIsSuccessful();
        self::assertCount(1, $crawler->filter('form[action*="/research"]'), 'Recherche-Button muss in der Detailansicht vorhanden sein.');
        self::assertCount(1, $crawler->filter('button:contains("KI-Recherche")'));
    }
}
