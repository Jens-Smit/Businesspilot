<?php

namespace App\Service\Ai;

use App\Entity\Customer;
use App\Service\Lead\LeadScorer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Rechercheiert ein Unternehmen per KI, um fehlende Kundendaten (Lücken) zu füllen.
 * Nur leere Felder werden ergänzt – bestehende Daten bleiben unverändert.
 */
final class CompanyResearcher
{
    private const SYSTEM = <<<'TXT'
Du bist ein Recherche-Assistent für B2B-Leads in der deutschen Gastronomie.
Zu einem gegebenen Unternehmen füllst du fehlende Stammdaten auf Basis deines Wissens über die Firma, ihre Website, Branche und ihren Standort.
Regeln:
- Fülle NUR die als "offen" markierten Felder. Alle anderen Felder stehen dir nur als Kontext zur Verfügung.
- Erfinde keine Fakten: Wenn du zu einem Feld keine belastbare Angabe machen kannst, gib null zurück.
- contactName: Name einer realen Geschäftsführung/Inhabers, wenn bekannt. Sonst null.
- contactEmail: Offizielle Kontakt-E-Mail-Adresse des Betriebs (z. B. info@..., reservierung@...), wenn öffentlich findbar. Keine privaten Adressen erraten. Sonst null.
- website/phone: Nur wenn du die Angabe sicher einordnen kannst (z. B. bekannte Domain des Betriebs), sonst null.
- employeeCount/seats: realistische Schätzung für den Betriebstyp (Restaurant/Café/Bar), sonst null.
- digitalizationRate: grobe Schätzung 0-100 (Online-Reservierung, Bestellsysteme, digitale Speisekarte), sonst null.
- description: 1-2 Sätze über den Betrieb (Küche, Konzept, Besonderheiten), sonst null.
Antworte AUSSCHLIESSLICH mit einem JSON-Objekt, ohne Erklärung, ohne Markdown-Codeblock.
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.mailer')]
        private readonly AgentInterface $agent,
        private readonly LeadScorer $scorer,
    ) {
    }

    /**
     * Ob der Kunde noch unausgefüllte recherchierbare Felder hat.
     */
    public function hasGaps(Customer $customer): bool
    {
        foreach ($this->openFields($customer) as $_label) {
            return true;
        }

        return false;
    }

    /**
     * Rechercheiert fehlende Felder und füllt sie im Kunden-Objekt.
     *
     * @return list<string> Liste der aktualisierten Felder
     */
    public function researchAndFill(Customer $customer): array
    {
        $open = $this->openFields($customer);
        if (!$open) {
            return [];
        }

        $context = \sprintf(
            "UNTERNEHMEN: %s\nOrt: %s\nLand: %s\nWebsite: %s\nBranche: %s\nBeschreibung: %s\n",
            $customer->company,
            trim(($customer->zip ?? '').' '.($customer->city ?? '')),
            $customer->country ?? '',
            $customer->website ?? '(unbekannt)',
            $customer->industry ?? '(unbekannt)',
            $customer->description ?? '(keine)',
        );
        $task = "OFFENE FELDER (nur diese ausfüllen):\n";
        foreach ($open as $prop => $label) {
            $task .= "- {$prop}: {$label}\n";
        }
        $task .= "\nGib JSON zurück mit genau diesen Keys, z. B. {\"".array_key_first($open)."\": \"...\"}. Nicht recherchierbare Felder = null.";

        $data = JsonResponder::call($this->agent, self::SYSTEM, $context.$task, 0.3);

        $updated = [];
        foreach ($open as $prop => $_label) {
            $value = $data[$prop] ?? null;
            if (null === $value || '' === trim((string) $value)) {
                continue;
            }
            if ('null' === mb_strtolower(trim((string) $value))) {
                continue;
            }
            if ($this->apply($customer, $prop, (string) $value)) {
                $updated[] = $prop;
            }
        }

        if ($updated) {
            $this->scorer->apply($customer);
        }

        return $updated;
    }

    /** @return array<string, string> property => Beschreibung für die KI */
    private function openFields(Customer $customer): array
    {
        $fields = [
            'contactName' => [$customer->contactName, 'Ansprechpartner (Geschäftsführung/Inhaber)'],
            'contactEmail' => [$customer->contactEmail, 'E-Mail-Adresse des Betriebs (nur wenn auf der Website/im Impressum öffentlich findbar, sonst null)'],
            'phone' => [$customer->phone, 'Telefonnummer'],
            'website' => [$customer->website, 'Website'],
            'industry' => [$customer->industry, 'Branche'],
            'employeeCount' => [$customer->employeeCount, 'Anzahl Mitarbeiter (ganze Zahl)'],
            'seats' => [$customer->seats, 'Sitzplätze (ganze Zahl)'],
            'digitalizationRate' => [$customer->digitalizationRate, 'Digitalisierungsquote 0-100 (ganze Zahl)'],
            'description' => [$customer->description, 'Kurzbeschreibung des Betriebs'],
        ];
        $open = [];
        foreach ($fields as $prop => [$current, $label]) {
            if (null === $current || '' === trim((string) $current)) {
                $open[$prop] = $label;
            }
        }

        return $open;
    }

    private function apply(Customer $c, string $prop, string $value): bool
    {
        $value = trim($value);
        switch ($prop) {
            case 'employeeCount':
            case 'seats':
                $c->$prop = max(1, (int) filter_var($value, \FILTER_SANITIZE_NUMBER_INT));
                break;
            case 'digitalizationRate':
                $n = (int) filter_var($value, \FILTER_SANITIZE_NUMBER_INT);
                $c->digitalizationRate = max(0, min(100, $n));
                break;
            case 'website':
                if (!preg_match('#^https?://#i', $value)) {
                    $value = 'https://'.$value;
                }
                $c->website = mb_substr($value, 0, 255);
                break;
            case 'contactEmail':
                $value = filter_var(trim($value), \FILTER_VALIDATE_EMAIL) ?: null;
                if (null === $value) {
                    return false;
                }
                $c->contactEmail = mb_substr($value, 0, 255);
                break;
            default:
                $c->$prop = mb_substr($value, 0, 255);
        }

        return true;
    }
}
