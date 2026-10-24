<?php

namespace App\Repository;

use App\Entity\MarketingPost;
use App\Enum\MarketingPostStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<MarketingPost> */
class MarketingPostRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MarketingPost::class);
    }

    /** Beitragsplan: nach Ausführungsdatum, Einträge ohne Datum ans Ende */
    public function findPlan(): array
    {
        return $this->createQueryBuilder('p')
            ->addSelect('p, CASE WHEN p.plannedAt IS NULL THEN 1 ELSE 0 END AS HIDDEN plannedNull')
            ->orderBy('plannedNull', 'ASC')
            ->addOrderBy('p.plannedAt', 'ASC')
            ->addOrderBy('p.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /** @return list<MarketingPost> freigegebene Beiträge, deren Ausführungsdatum erreicht ist */
    public function findDue(\DateTimeImmutable $now): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.status = :status')
            ->andWhere('p.plannedAt <= :now')
            ->setParameter('status', MarketingPostStatus::Approved)
            ->setParameter('now', $now)
            ->orderBy('p.plannedAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    public function countDrafts(): int
    {
        return $this->count(['status' => MarketingPostStatus::Draft]);
    }

    public function countScheduled(): int
    {
        return $this->count(['status' => MarketingPostStatus::Approved]);
    }

    public function countPublished(): int
    {
        return $this->count(['status' => MarketingPostStatus::Published]);
    }

    /** @return list<MarketingPost> */
    public function findFailed(): array
    {
        return $this->findBy(['status' => MarketingPostStatus::Failed], ['updatedAt' => 'DESC']);
    }
}
