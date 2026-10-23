<?php

namespace App\Repository;

use App\Entity\SupportTicket;
use App\Enum\SupportTicketStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<SupportTicket> */
class SupportTicketRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SupportTicket::class);
    }

    /** @return array<string, int> Status-Wert => Anzahl */
    public function countByStatus(): array
    {
        $rows = $this->createQueryBuilder('t')
            ->select('t.status', 'COUNT(t.id) AS c')
            ->groupBy('t.status')
            ->getQuery()
            ->getArrayResult();

        $out = [];
        foreach ($rows as $row) {
            $status = $row['status'];
            $out[$status instanceof SupportTicketStatus ? $status->value : (string) $status] = (int) $row['c'];
        }

        return $out;
    }

    public function countOpen(): int
    {
        return (int) $this->createQueryBuilder('t')
            ->select('COUNT(t.id)')
            ->where('t.status NOT IN (:closed)')
            ->setParameter('closed', [SupportTicketStatus::Resolved, SupportTicketStatus::Closed])
            ->getQuery()
            ->getSingleScalarResult();
    }

    /** @return list<SupportTicket> */
    public function findByStatus(?SupportTicketStatus $status): array
    {
        return null === $status
            ? $this->findBy([], ['updatedAt' => 'DESC'])
            : $this->findBy(['status' => $status], ['updatedAt' => 'DESC']);
    }

    /** @return list<SupportTicket> */
    public function findRecent(int $limit): array
    {
        return $this->findBy([], ['updatedAt' => 'DESC'], $limit);
    }
}
