<?php

namespace App\Service\Ai\Tool;

use App\Repository\SupportKnowledgeRepository;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

#[AsTool(
    name: 'support_knowledge',
    description: 'Durchsucht die Hilfe-Wissensbasis zu GastroOS ("Vision Gastro"): Anleitungen, Funktionen und FAQ zu Reservierungen, Tischen, Dienstplänen, Zeiterfassung, Fehlzeiten, Lohnabrechnung, Verträgen, Rollen & Rechten, Abrechnung und Schnittstellen. Nutze kurze deutsche Suchbegriffe. Verwende ausschliesslich Fakten aus dem Ergebnis, erfinde nichts dazu.',
)]
final readonly class SupportKnowledgeTool
{
    public function __construct(private SupportKnowledgeRepository $knowledge)
    {
    }

    /**
     * @param string $query Suchbegriffe, z. B. "Reservierung anlegen" oder "Passwort vergessen"
     */
    public function __invoke(string $query): string
    {
        $entries = $this->knowledge->search($query, 4);
        if (!$entries) {
            return 'Keine passenden Einträge in der Hilfe-Wissensbasis gefunden. Mache keine konkreten Produktaussagen zu diesem Thema und sage ehrlich, dass du die Antwort intern prüfen musst.';
        }

        $out = [];
        foreach ($entries as $entry) {
            $out[] = '### '.$entry->title."\n".mb_substr($entry->content, 0, 2500);
        }

        return implode("\n\n", $out);
    }
}
