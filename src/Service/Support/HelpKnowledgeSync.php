<?php

namespace App\Service\Support;

use App\Entity\SupportKnowledge;
use App\Repository\SupportKnowledgeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Contracts\HttpClient\HttpClientInterface;

/**
 * Synchronisiert die Support-Wissensbasis mit der Hilfe-JSON aus dem GastroOS_help-Repository
 * (help-content.json: Kategorien, Anleitungen, Tabellen und FAQ). Manuell gepflegte
 * Einträge (source = manual) bleiben unberührt; nicht mehr vorhandene Hilfe-Einträge werden entfernt.
 */
final class HelpKnowledgeSync
{
    public function __construct(
        private readonly HttpClientInterface $httpClient,
        private readonly EntityManagerInterface $em,
        private readonly SupportKnowledgeRepository $knowledge,
        #[Autowire('%app.help_content_url%')]
        private readonly string $helpUrl,
    ) {
    }

    /** @return array{created:int, updated:int, removed:int} */
    public function sync(): array
    {
        $response = $this->httpClient->request('GET', $this->helpUrl, ['headers' => ['Accept' => 'application/json']]);
        $statusCode = $response->getStatusCode();
        if (200 !== $statusCode) {
            throw new \RuntimeException('help-content.json konnte nicht geladen werden (HTTP '.$statusCode.').');
        }

        $data = json_decode($response->getContent(), true, 512, \JSON_THROW_ON_ERROR);
        if (!\is_array($data)) {
            throw new \RuntimeException('help-content.json hat ein unerwartetes Format.');
        }

        $created = 0;
        $updated = 0;
        $seen = [];

        // Kontakt-/Support-Infos als angehefteter Eintrag (fließt immer in den KI-Prompt)
        $contact = $data['contact'] ?? null;
        if (\is_array($contact)) {
            $content = trim(trim((string) ($contact['text'] ?? ''))."\n\n".trim((string) ($contact['responseTime'] ?? '')));
            if ('' !== $content) {
                $this->upsertEntry('meta/contact', 'Support & Kontakt', null, $content, true, $created, $updated);
                $seen['meta/contact'] = true;
            }
        }

        foreach (($data['categories'] ?? []) as $category) {
            if (!\is_array($category)) {
                continue;
            }
            $catId = trim((string) ($category['id'] ?? ''));
            $catTitle = trim((string) ($category['title'] ?? '')) ?: $catId;
            if ('' === $catId) {
                continue;
            }

            foreach ((array) ($category['guides'] ?? []) as $i => $guide) {
                if (!\is_array($guide)) {
                    continue;
                }
                $externalId = $catId.'/g/'.$i;
                $this->upsertEntry($externalId, $catTitle.' – '.trim((string) ($guide['title'] ?? 'Anleitung')), $catTitle, $this->guideContent($guide), false, $created, $updated);
                $seen[$externalId] = true;
            }

            foreach ((array) ($category['tables'] ?? []) as $i => $table) {
                if (!\is_array($table)) {
                    continue;
                }
                $externalId = $catId.'/t/'.$i;
                $this->upsertEntry($externalId, $catTitle.' – Tabelle: '.trim((string) ($table['title'] ?? 'Felder')), $catTitle, $this->tableContent($table), false, $created, $updated);
                $seen[$externalId] = true;
            }

            foreach ((array) ($category['faqs'] ?? []) as $i => $faq) {
                if (!\is_array($faq)) {
                    continue;
                }
                $externalId = $catId.'/f/'.$i;
                $this->upsertEntry($externalId, trim((string) ($faq['q'] ?? 'FAQ')), $catTitle, trim((string) ($faq['a'] ?? '')), false, $created, $updated);
                $seen[$externalId] = true;
            }
        }

        // Nicht mehr vorhandene Hilfe-Einträge entfernen
        $removed = 0;
        foreach ($this->knowledge->findBySource(SupportKnowledge::SOURCE_HELP_REPO) as $entry) {
            if (!isset($seen[(string) $entry->externalId])) {
                $this->em->remove($entry);
                ++$removed;
            }
        }

        $this->em->flush();

        return ['created' => $created, 'updated' => $updated, 'removed' => $removed];
    }

    private function upsertEntry(string $externalId, string $title, ?string $category, string $content, bool $pinned, int &$created, int &$updated): void
    {
        if ('' === trim($title) || '' === trim($content)) {
            return;
        }

        $entry = $this->knowledge->findOneBy(['externalId' => $externalId]);
        if (null === $entry) {
            $entry = new SupportKnowledge();
            $entry->source = SupportKnowledge::SOURCE_HELP_REPO;
            $entry->externalId = mb_substr($externalId, 0, 255);
            ++$created;
        } else {
            ++$updated;
        }

        $entry->title = mb_substr(trim($title), 0, 255);
        $entry->category = null !== $category && '' !== trim($category) ? mb_substr($category, 0, 150) : null;
        $entry->content = $content;
        $entry->pinned = $pinned;
        $entry->updatedAt = new \DateTimeImmutable();
        $this->em->persist($entry);
    }

    /** @param array<string, mixed> $guide */
    private function guideContent(array $guide): string
    {
        $lines = [];
        $intro = trim((string) ($guide['intro'] ?? ''));
        if ('' !== $intro) {
            $lines[] = $intro;
        }
        foreach ((array) ($guide['steps'] ?? []) as $n => $step) {
            $lines[] = ((int) $n + 1).'. '.strip_tags((string) $step);
        }
        foreach ((array) ($guide['notes'] ?? []) as $note) {
            if (\is_array($note)) {
                $type = (string) ($note['type'] ?? 'hinweis');
                $label = 'warn' === $type ? 'Achtung' : ('tip' === $type ? 'Tipp' : 'Hinweis');
                $lines[] = $label.': '.strip_tags((string) ($note['text'] ?? ''));
            }
        }

        return trim(implode("\n", $lines));
    }

    /** @param array<string, mixed> $table */
    private function tableContent(array $table): string
    {
        $columns = array_map(static fn ($c): string => (string) $c, (array) ($table['columns'] ?? []));
        $lines = [];
        foreach ((array) ($table['rows'] ?? []) as $row) {
            if (!\is_array($row)) {
                continue;
            }
            $cells = array_map(static fn ($c): string => (string) $c, $row);
            $lines[] = trim(($columns[0] ?? '').': '.($cells[1] ?? $cells[0] ?? ''));
        }

        return trim(implode("\n", $lines));
    }
}
