<?php

namespace App\Repository;

use App\Entity\SupportKnowledge;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<SupportKnowledge> */
class SupportKnowledgeRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SupportKnowledge::class);
    }

    /** @return list<SupportKnowledge> */
    public function findPinned(): array
    {
        return $this->findBy(['pinned' => true], ['title' => 'ASC']);
    }

    /** @return list<SupportKnowledge> */
    public function findBySource(string $source): array
    {
        return $this->findBy(['source' => $source], ['title' => 'ASC']);
    }

    /** Einfache Stichwortsuche (Wissensbasis ist klein, daher in PHP bewertet) @return list<SupportKnowledge> */
    public function search(string $query, int $limit = 4): array
    {
        $terms = array_values(array_filter(
            preg_split('/[\s,;.]+/u', mb_strtolower($query)) ?: [],
            static fn (string $t): bool => mb_strlen($t) >= 3,
        ));
        $all = $this->findBy([], ['pinned' => 'DESC', 'title' => 'ASC']);
        if (!$terms) {
            return \array_slice($all, 0, $limit);
        }

        $scored = [];
        foreach ($all as $entry) {
            $haystack = mb_strtolower($entry->title.' '.($entry->category ?? '').' '.$entry->content);
            $score = 0;
            foreach ($terms as $term) {
                if (str_contains($haystack, $term)) {
                    ++$score;
                }
            }
            if ($score > 0) {
                $scored[] = [$score, $entry];
            }
        }
        usort($scored, static fn (array $a, array $b): int => $b[0] <=> $a[0]);

        return array_map(static fn (array $x): SupportKnowledge => $x[1], \array_slice($scored, 0, $limit));
    }
}
