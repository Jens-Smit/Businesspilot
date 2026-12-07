<?php

namespace App\Tests\Functional;

use App\Repository\CustomerRepository;
use App\Tests\Support\AuthenticatedClientTrait;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\DomCrawler\Field\ChoiceFormField;

/**
 * E2E-Test: Import einer Lead-CSV-Datei ueber das Import-Formular (/kunden/import).
 *
 * Die Test-CSV wird mit anonymisierten Musterdaten erzeugt; echte Lead-Daten
 * duerfen aus Datenschutzgruenden nicht im Repository liegen.
 */
final class CustomerCsvImportTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    private string $csvPath;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->followRedirects(true);
        // Alle Routen liegen hinter der Login-Firewall, daher meldet sich der Testclient an.
        $this->loginTestUser($this->client);

        $this->csvPath = sys_get_temp_dir().'/customer-csv-import-test.csv';
        file_put_contents($this->csvPath, self::fixtureCsv());
    }

    protected function tearDown(): void
    {
        @unlink($this->csvPath);

        parent::tearDown();
    }

    private static function fixtureCsv(): string
    {
        $header = 'Unternehmen;Ansprechpartner;E-Mail;Telefon;Website;Straße;PLZ;Ort;Land;Branche;Mitarbeiter;Sitzplätze;Digitalisierungsquote;Beschreibung;Status;Leadbewertung;Quelle;Notizen';
        $rows = [
            'Musterrestaurant Nord;Geschäftsleitung;info@muster-nord.example;0451 000000;https://muster-nord.example;Breite Str. 2;23552;Lübeck;Deutschland;Restaurant;25;175;55;Musterlokal für den Import-Test;Neu;B;muster-nord.example;Reservierung primär telefonisch',
            'Mustercafé Süd;Inhaberin;kontakt@muster-sued.example;030 111111;https://muster-sued.example;Hauptstr. 5;10115;Berlin;Deutschland;Café;12;60;70;Mustercafé für den Import-Test;Neu;A;muster-sued.example;Online-Bestellung vorhanden',
            'Musterbistro Ost;Leitung;ungueltige-email;0351 222222;https://muster-ost.example;Altmarkt 1;01067;Dresden;Deutschland;Bistro;8;40;30;Zeile mit ungueltiger E-Mail;Neu;C;muster-ost.example;Wird uebersprungen',
            'Musterrestaurant Nord;Leitung;info@muster-nord.example;040 333333;https://muster-nord.example;Hafenstr. 9;20359;Hamburg;Deutschland;Restaurant;18;90;45;E-Mail-Dublette – aktualisiert statt neu angelegt;Neu;C;muster-nord.example;Zweiter Standort',
            'Musterkantine West;Betriebsleitung;kantine@muster-west.example;0211 444444;https://muster-kantine.example;Königsallee 3;40212;Düsseldorf;Deutschland;Kantine;30;120;65;Musterkantine für den Import-Test;Neu;B;muster-kantine.example;Lieferschein-Prozesse analog',
        ];

        return $header."\n".implode("\n", $rows)."\n";
    }

    public function testImportPageRenders(): void
    {
        $this->client->request('GET', '/customers/import');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('form input[type=file]');
    }

    public function testLeadCsvImportCreatesCustomers(): void
    {
        $repo = static::getContainer()->get(CustomerRepository::class);
        $repo->createQueryBuilder('c')->delete()->getQuery()->execute();

        $crawler = $this->client->request('GET', '/customers/import');
        $form = $crawler->selectButton('Importieren')->form();
        $form['csv_import[file]'] = $this->csvPath;
        $updateExisting = $form['csv_import[updateExisting]'];
        \assert($updateExisting instanceof ChoiceFormField);
        if (!$updateExisting->hasValue()) {
            $updateExisting->tick();
        }

        $this->client->submit($form);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Import abgeschlossen');

        $count = (int) $repo->createQueryBuilder('c')->select('count(c.id)')->getQuery()->getSingleScalarResult();
        // 5 Datenzeilen: 1 Zeile mit ungueltiger E-Mail wird uebersprungen,
        // 1 Zeile ist eine E-Mail-Dublette (wird aktualisiert statt neu angelegt) -> 3 Kunden.
        self::assertSame(3, $count, 'Alle Zeilen ausser der Fehler-Zeile muessen importiert worden sein.');

        $nord = $repo->findOneBy(['company' => 'Musterrestaurant Nord']);
        self::assertNotNull($nord, 'Erster Datensatz der CSV muss importiert sein.');
        self::assertSame('info@muster-nord.example', $nord->contactEmail);
        self::assertSame('Hamburg', $nord->city, 'Dubletten-Zeile muss den bestehenden Kunden aktualisiert haben.');
    }

    public function testReimportUpdatesInsteadOfDuplicates(): void
    {
        $repo = static::getContainer()->get(CustomerRepository::class);
        $repo->createQueryBuilder('c')->delete()->getQuery()->execute();

        $crawler = $this->client->request('GET', '/customers/import');
        $form = $crawler->selectButton('Importieren')->form();
        $form['csv_import[file]'] = $this->csvPath;
        $updateExisting = $form['csv_import[updateExisting]'];
        \assert($updateExisting instanceof ChoiceFormField);
        if (!$updateExisting->hasValue()) {
            $updateExisting->tick();
        }
        $this->client->submit($form);

        $afterFirst = (int) $repo->createQueryBuilder('c')->select('count(c.id)')->getQuery()->getSingleScalarResult();

        $crawler = $this->client->request('GET', '/customers/import');
        $form = $crawler->selectButton('Importieren')->form();
        $form['csv_import[file]'] = $this->csvPath;
        $updateExisting = $form['csv_import[updateExisting]'];
        \assert($updateExisting instanceof ChoiceFormField);
        if (!$updateExisting->hasValue()) {
            $updateExisting->tick();
        }
        $this->client->submit($form);

        $afterSecond = (int) $repo->createQueryBuilder('c')->select('count(c.id)')->getQuery()->getSingleScalarResult();

        self::assertSame($afterFirst, $afterSecond, 'Erneuter Import darf keine Duplikate erzeugen.');
    }
}
