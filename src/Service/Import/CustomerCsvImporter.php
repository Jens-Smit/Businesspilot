<?php

namespace App\Service\Import;

use App\Entity\Customer;
use App\Enum\LeadStatus;
use App\Repository\CustomerRepository;
use App\Service\Lead\LeadScorer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Validator\Validator\ValidatorInterface;

final class CustomerCsvImporter
{
    /** Spaltenname (normalisiert) => Property */
    private const ALIASES = [
        'company' => ['unternehmen', 'firma', 'firmenname', 'company', 'name', 'kunde'],
        'contactName' => ['ansprechpartner', 'kontakt', 'kontaktperson', 'contact', 'contactname'],
        'contactEmail' => ['email', 'e-mail', 'mail', 'emailadresse', 'kontaktemail', 'contactemail'],
        'phone' => ['telefon', 'tel', 'phone', 'telefonnummer'],
        'website' => ['website', 'web', 'url', 'homepage', 'webseite'],
        'street' => ['strasse', 'straße', 'adresse', 'anschrift', 'address', 'street'],
        'zip' => ['plz', 'postleitzahl', 'zip'],
        'city' => ['ort', 'stadt', 'city'],
        'country' => ['land', 'country'],
        'industry' => ['branche', 'industry'],
        'employeeCount' => ['mitarbeiter', 'mitarbeiteranzahl', 'anzahlmitarbeiter', 'employees', 'employeecount'],
        'seats' => ['sitzplaetze', 'sitzplätze', 'sitzplatze', 'arbeitsplaetze', 'seats'],
        'description' => ['beschreibung', 'description'],
        'digitalizationRate' => ['digitalisierungsquote', 'digitalisierung', 'digitalizationrate', 'digitalization'],
        'leadScore' => ['leadbewertung', 'leadscore', 'bewertung', 'score'],
        'status' => ['status'],
        'source' => ['quelle', 'source'],
        'notes' => ['notizen', 'notiz', 'bemerkung', 'notes'],
    ];

    /** @var array<string, string>|null normalisierter Alias => Property */
    private ?array $aliasMap = null;

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly CustomerRepository $customers,
        private readonly ValidatorInterface $validator,
        private readonly LeadScorer $scorer,
    ) {
    }

    /** @return array{created:int, updated:int, skipped:int, errors:list<string>} */
    public function import(string $path, bool $updateExisting = true): array
    {
        $content = (string) file_get_contents($path);
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content) ?? $content;
        if (!mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'Windows-1252');
        }

        $delimiter = $this->detectDelimiter($content);
        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $content);
        rewind($handle);

        $result = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'errors' => []];
        $header = fgetcsv($handle, 0, $delimiter, '"', '');
        if (!$header) {
            fclose($handle);
            $result['errors'][] = 'Die Datei ist leer oder hat keine Kopfzeile.';

            return $result;
        }

        $map = [];
        foreach ($header as $i => $col) {
            $prop = $this->aliasMap()[$this->normalize((string) $col)] ?? null;
            if ($prop) {
                $map[$i] = $prop;
            }
        }
        if (!\in_array('company', $map, true)) {
            fclose($handle);
            $result['errors'][] = 'Spalte "Unternehmen" (oder "Firma"/"Company") fehlt in der Kopfzeile.';

            return $result;
        }

        $line = 1;
        $seen = [];
        while (false !== ($row = fgetcsv($handle, 0, $delimiter, '"', ''))) {
            ++$line;
            if (1 === \count($row) && (null === $row[0] || '' === trim($row[0]))) {
                continue; // Leerzeile
            }

            $data = [];
            foreach ($map as $i => $prop) {
                $value = isset($row[$i]) ? trim((string) $row[$i]) : '';
                if ('' !== $value) {
                    $data[$prop] = $value;
                }
            }
            if (empty($data['company'])) {
                ++$result['skipped'];
                $result['errors'][] = "Zeile $line: Unternehmen fehlt – übersprungen.";
                continue;
            }

            $existing = null;
            if (!empty($data['contactEmail'])) {
                $existing = $seen[mb_strtolower($data['contactEmail'])] ?? $this->customers->findOneByEmail($data['contactEmail']);
            }
            $existing ??= $this->customers->findOneByCompanyAndCity($data['company'], $data['city'] ?? null);

            if ($existing && !$updateExisting) {
                ++$result['skipped'];
                continue;
            }

            $customer = $existing ?? new Customer();
            $this->hydrate($customer, $data);

            $violations = $this->validator->validate($customer);
            if (\count($violations) > 0) {
                ++$result['skipped'];
                $msgs = [];
                foreach ($violations as $v) {
                    $msgs[] = $v->getMessage();
                }
                $result['errors'][] = "Zeile $line ({$data['company']}): ".implode('; ', $msgs);
                if (!$existing) {
                    continue;
                }
                $this->em->refresh($customer);
                continue;
            }

            if (!isset($data['leadScore'])) {
                $this->scorer->apply($customer);
            }

            $this->em->persist($customer);
            if (!empty($data['contactEmail'])) {
                $seen[mb_strtolower($data['contactEmail'])] = $customer;
            }
            $existing ? ++$result['updated'] : ++$result['created'];

            if (0 === ($result['created'] + $result['updated']) % 100) {
                $this->em->flush();
            }
        }
        fclose($handle);
        $this->em->flush();

        return $result;
    }

    /** @param array<string, string> $data */
    private function hydrate(Customer $c, array $data): void
    {
        foreach ($data as $prop => $value) {
            switch ($prop) {
                case 'employeeCount':
                case 'seats':
                    $c->$prop = $this->toInt($value);
                    break;
                case 'digitalizationRate':
                    $n = $this->toInt($value);
                    $c->digitalizationRate = null === $n ? null : max(0, min(100, $n));
                    break;
                case 'leadScore':
                    $c->leadScore = max(0, min(100, $this->toInt($value) ?? 0));
                    break;
                case 'status':
                    $c->status = LeadStatus::fromLabelOrValue($value) ?? $c->status;
                    break;
                case 'contactEmail':
                    $c->contactEmail = mb_strtolower($value);
                    break;
                default:
                    $c->$prop = $value;
            }
        }
    }

    private function toInt(string $value): ?int
    {
        $clean = preg_replace('/[^\d\-]/', '', str_replace(['.', ' '], '', explode(',', $value)[0]));

        return '' === $clean || '-' === $clean ? null : (int) $clean;
    }

    private function detectDelimiter(string $content): string
    {
        $firstLine = strtok($content, "\r\n") ?: '';
        $counts = [';' => substr_count($firstLine, ';'), ',' => substr_count($firstLine, ','), "\t" => substr_count($firstLine, "\t")];
        arsort($counts);

        return (string) array_key_first($counts);
    }

    /** @return array<string, string> */
    private function aliasMap(): array
    {
        if (null === $this->aliasMap) {
            $this->aliasMap = [];
            foreach (self::ALIASES as $prop => $aliases) {
                foreach ($aliases as $alias) {
                    $this->aliasMap[$this->normalize($alias)] = $prop;
                }
                $this->aliasMap[$this->normalize($prop)] = $prop;
            }
        }

        return $this->aliasMap;
    }

    private function normalize(string $s): string
    {
        $s = mb_strtolower(trim($s));
        $s = strtr($s, ['ä' => 'ae', 'ö' => 'oe', 'ü' => 'ue', 'ß' => 'ss']);

        return preg_replace('/[^a-z0-9]/', '', $s) ?? '';
    }

    public static function sampleCsv(): string
    {
        return "\xEF\xBB\xBF".implode("\r\n", [
            'Unternehmen;Ansprechpartner;E-Mail;Telefon;Website;Straße;PLZ;Ort;Land;Branche;Mitarbeiter;Sitzplätze;Digitalisierungsquote;Beschreibung;Status;Leadbewertung;Quelle;Notizen',
            'Muster Logistik GmbH;Anna Beispiel;anna.beispiel@muster-logistik.example;040 123456;https://muster-logistik.example;Hafenstraße 1;23552;Lübeck;Deutschland;Logistik;85;40;35;Spedition mit viel Papierprozessen im Lager;Neu;;Messe 2026;Interesse an Workflow-Automatisierung',
            'Nord Steuerberatung;Jan Test;jan.test@nord-stb.example;;https://nord-stb.example;Marktplatz 5;24103;Kiel;Deutschland;Steuerberatung;22;18;50;Kanzlei, Mandantenkommunikation per Post;Neu;;Empfehlung;',
        ])."\r\n";
    }
}
