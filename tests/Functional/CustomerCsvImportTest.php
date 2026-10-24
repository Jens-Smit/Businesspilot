<?php

namespace App\\Tests\\Functional;

use App\\Repository\\CustomerRepository;
use App\\Tests\\Support\\AuthenticatedClientTrait;
use Symfony\\Bundle\\FrameworkBundle\\KernelBrowser;
use Symfony\\Bundle\\FrameworkBundle\\Test\\WebTestCase;
use Symfony\\Component\\DomCrawler\\Field\\ChoiceFormField;

/**
 * E2E-Test: Import der Lead-CSV-Datei über das Import-Formular (/kunden/import).
 */
final class CustomerCsvImportTest extends WebTestCase
{
    use AuthenticatedClientTrait;

    private KernelBrowser $client;

    protected function setUp(): void
    {
        $this->client = static::createClient();
        $this->client->followRedirects(true);
        // Alle Routen liegen hinter der Login-Firewall, daher meldet sich der Testclient an.
        $this->loginTestUser($this->client);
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

        $csvPath = static::getContainer()->getParameter('kernel.project_dir').'/visiongastro-leads-batch1-2.csv';
        self::assertFileExists($csvPath);

        $expectedRows = max(0, \\count(file($csvPath)) - 1);

        $crawler = $this->client->request('GET', '/customers/import');
        $form = $crawler->selectButton('Importieren')->form();
        $form['csv_import[file]'] = $csvPath;
        $updateExisting = $form['csv_import[updateExisting]'];
        \\assert($updateExisting instanceof ChoiceFormField);
        if (!$updateExisting->hasValue()) {
            $updateExisting->tick();
        }

        $this->client->submit($form);

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('body', 'Import abgeschlossen');

        $count = (int) $repo->createQueryBuilder('c')->select('count(c.id)')->getQuery()->getSingleScalarResult();
        // 136 Datenzeilen: 1 Zeile mit ungültiger E-Mail wird übersprungen,
        // 1 Zeile ist eine E-Mail-Dublette (wird aktualisiert statt neu angelegt) -> 134 Kunden.
        self::assertSame(134, $count, 'Alle Zeilen außer der einen Fehler-Zeile müssen importiert worden sein.');

        $schiffer = $repo->findOneBy(['company' => 'Schiffergesellschaft']);
        self::assertNotNull($schiffer, 'Erster Datensatz der CSV muss importiert sein.');
        self::assertSame('restaurant@schiffergesellschaft.de', $schiffer->contactEmail);
        self::assertSame('Lübeck', $schiffer->city);
    }

    public function testReimportUpdatesInsteadOfDuplicates(): void
    {
        $repo = static::getContainer()->get(CustomerRepository::class);
        $repo->createQueryBuilder('c')->delete()->getQuery()->execute();

        $csvPath = static::getContainer()->getParameter('kernel.project_dir').'/visiongastro-leads-batch1-2.csv';

        $crawler = $this->client->request('GET', '/customers/import');
        $form = $crawler->selectButton('Importieren')->form();
        $form['csv_import[file]'] = $csvPath;
        $updateExisting = $form['csv_import[updateExisting]'];
        \\assert($updateExisting instanceof ChoiceFormField);
        if (!$updateExisting->hasValue()) {
            $updateExisting->tick();
        }
        $this->client->submit($form);

        $afterFirst = (int) $repo->createQueryBuilder('c')->select('count(c.id)')->getQuery()->getSingleScalarResult();

        $crawler = $this->client->request('GET', '/customers/import');
        $form = $crawler->selectButton('Importieren')->form();
        $form['csv_import[file]'] = $csvPath;
        $updateExisting = $form['csv_import[updateExisting]'];
        \\assert($updateExisting instanceof ChoiceFormField);
        if (!$updateExisting->hasValue()) {
            $updateExisting->tick();
        }
        $this->client->submit($form);

        $afterSecond = (int) $repo->createQueryBuilder('c')->select('count(c.id)')->getQuery()->getSingleScalarResult();

        self::assertSame($afterFirst, $afterSecond, 'Erneuter Import darf keine Duplikate erzeugen.');
    }
}
