<?php

namespace App\Service\Ai\Tool;

use App\Repository\ProductKnowledgeRepository;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

#[AsTool(
    name: 'product_knowledge',
    description: 'Durchsucht die interne Wissensbasis zum SaaS-Produkt (Funktionen, Preise, Vorteile, Zielgruppen, Einwandbehandlung, Referenzen). Nutze kurze deutsche Suchbegriffe. Verwende ausschliesslich Fakten aus dem Ergebnis, erfinde nichts dazu.',
)]
final readonly class ProductKnowledgeTool
{
    public function __construct(private ProductKnowledgeRepository $knowledge)
    {
    }

    /**
     * @param string $query Suchbegriffe, z.B. "Preis Schnittstellen DATEV"
     */
    public function __invoke(string $query): string
    {
        $entries = $this->knowledge->search($query, 4);
        if (!$entries) {
            return 'Keine passenden Einträge in der Wissensbasis gefunden. Mache keine konkreten Produktaussagen zu diesem Thema.';
        }

        $out = [];
        foreach ($entries as $entry) {
            $out[] = '### '.$entry->title."\n".mb_substr($entry->content, 0, 2500);
        }

        return implode("\n\n", $out);
    }
}
