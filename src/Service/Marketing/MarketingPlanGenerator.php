<?php

namespace App\Service\Marketing;

use App\Entity\MarketingTopic;
use App\Repository\MarketingTopicRepository;
use App\Repository\SupportKnowledgeRepository;
use App\Service\Ai\JsonResponder;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Erstellt den Beitragsplan (Themen-Vorschlaege) fuer den Marketing Pilot
 * auf Grundlage von GastroOS und der Hilfe-Wissensbasis. Der User kann
 * ueber einen Prompt die Themen-Vorschlaege anpassen; offene Vorschlaege
 * (ohne erzeugte Beitraege) werden dabei ersetzt.
 */
final class MarketingPlanGenerator
{
    private const SYSTEM = <<<'TXT'
Du planst Content-Marketing fuer das Gastronomie-Betriebssystem GastroOS ("Vision Gastro": Reservierungen, Tischverwaltung, Dienstplaene, Zeiterfassung, Fehlzeiten, Lohnabrechnung, Vertraege, Rollen & Rechte, Abrechnung, Schnittstellen).
Grundlage ist die angehaengte Produkt- und Hilfe-Wissensbasis. Daraus erstellst du Themenvorschlaege fuer LinkedIn-Posts und Blogartikel.

Regeln:
- Zielgruppe: Gastronomen, Restaurant- und Hotelbetreiber, Geschaeftsfuehrer (keine Entwickler).
- Themen: konkrete Betriebsprobleme und Loesungen (z. B. Dienstplan-Chaos, No-Shows, Zeiterfassung, Personalmangel, Wochenendpech), Nutzen von GastroOS, How-tos aus der Hilfe.
- Jeder Vorschlag funktioniert eigenstaendig und verspricht einen klaren, messbaren Nutzen.
- Keine thematischen Dubletten zur Liste vorhandener Themen.
- Falls eine ANWEISUNG DES USERS gegeben ist, hat sie Vorrang: Themen, Ton und Fokus entsprechend anpassen.

Antworte AUSSCHLIESSLICH mit einem JSON-Objekt ohne Markdown-Codeblock:
{"topics": [{"title": "...", "description": "...", "audience": "...", "keywords": "...", "timing": "..."}]}
- title: praegnanter Arbeitstitel (max. 100 Zeichen)
- description: 2-3 Saetze, worum es geht und welcher Nutzen kommuniziert wird
- audience: konkrete Zielgruppe
- keywords: 3-5 Keywords/Hashtags, kommasepariert
- timing: Empfehlung, wann der Beitrag veroeffentlicht werden sollte (z. B. "Dienstag 09:00")
TXT;

    public function __construct(
        #[Autowire(service: 'ai.agent.analyst')]
        private readonly AgentInterface $agent,
        private readonly SupportKnowledgeRepository $knowledge,
        private readonly MarketingTopicRepository $topics,
        private readonly EntityManagerInterface $em,
        #[Autowire('%app.product_name%')]
        private readonly string $productName,
    ) {
    }

    /**
     * @param string|null $userPrompt optionale Anweisung des Users zur Anpassung der Themen
     *
     * @return int Anzahl neu angelegter Vorschlaege
     */
    public function generate(?string $userPrompt = null, int $count = 6): int
    {
        // Offene Vorschlaege ersetzen; Vorschlaege mit erzeugten Beitraegen bleiben als Verlauf
        foreach ($this->topics->findUnused() as $topic) {
            $this->em->remove($topic);
        }

        $user = 'PRODUKT: '.$this->productName."\n"
            .'WISSENSBASIS (GastroOS + Hilfe):'."\n".$this->knowledgeDigest()."\n\n"
            .'VORHANDENE THEMEN: '.$this->existingTitles()."\n";
        if (null !== $userPrompt && '' !== trim($userPrompt)) {
            $user .= 'ANWEISUNG DES USERS (hat Vorrang): '.trim($userPrompt)."\n\n";
        }
        $user .= 'AUFGABE: Erstelle '.max(1, min(10, $count)).' Themenvorschlaege als JSON.';

        $data = JsonResponder::call($this->agent, self::SYSTEM, $user, 0.5);
        $list = \is_array($data['topics'] ?? null) ? $data['topics'] : [];

        $created = 0;
        foreach ($list as $item) {
            if (!\is_array($item)) {
                continue;
            }
            $title = trim((string) ($item['title'] ?? ''));
            $description = trim((string) ($item['description'] ?? ''));
            if ('' === $title || '' === $description) {
                continue;
            }
            $topic = new MarketingTopic();
            $topic->title = mb_substr($title, 0, 255);
            $topic->description = mb_substr($description, 0, 4000);
            $topic->audience = '' !== trim((string) ($item['audience'] ?? '')) ? mb_substr(trim((string) $item['audience']), 0, 255) : null;
            $topic->keywords = '' !== trim((string) ($item['keywords'] ?? '')) ? mb_substr(trim((string) $item['keywords']), 0, 255) : null;
            $topic->timing = '' !== trim((string) ($item['timing'] ?? '')) ? mb_substr(trim((string) $item['timing']), 0, 100) : null;
            $this->em->persist($topic);
            ++$created;
        }

        $this->em->flush();

        return $created;
    }

    private function knowledgeDigest(): string
    {
        $out = '';
        foreach ($this->knowledge->findPinned() as $entry) {
            $out .= '### '.$entry->title."\n".mb_substr($entry->content, 0, 800)."\n\n";
        }
        if ('' === $out) {
            $out = '(keine angehefteten Eintraege) ';
        }

        $titles = [];
        foreach ($this->knowledge->findBy([], ['category' => 'ASC', 'title' => 'ASC'], 120) as $entry) {
            $titles[] = trim((string) $entry->category).' > '.$entry->title;
        }

        return mb_substr($out.'THEMEN DER HILFE: '.implode('; ', $titles), 0, 12000);
    }

    private function existingTitles(): string
    {
        $titles = [];
        foreach ($this->topics->findAll() as $topic) {
            $titles[] = $topic->title;
        }

        return [] === $titles ? '(keine)' : implode('; ', array_slice($titles, 0, 30));
    }
}
