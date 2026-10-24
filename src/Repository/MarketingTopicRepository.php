<?php

namespace App\Repository;

use App\Entity\MarketingTopic;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<MarketingTopic> */
class MarketingTopicRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MarketingTopic::class);
    }

    /** @return list<MarketingTopic> Vorschläge ohne erzeugte Beiträge (werden beim Neuplanen ersetzt) */
    public function findUnused(): array
    {
        return $this->createQueryBuilder('t')
            ->leftJoin('App\\Entity\\MarketingPost', 'p', 'WITH', 'p.topic = t.id')
            ->where('p.id IS NULL')
            ->getQuery()
            ->getResult();
    }

    public function hasPosts(MarketingTopic $topic): bool
    {
        return null !== $this->createQueryBuilder('t')
            ->select('t.id')
            ->leftJoin('App\\Entity\\MarketingPost', 'p', 'WITH', 'p.topic = t.id')
            ->where('t.id = :id')
            ->andWhere('p.id IS NOT NULL')
            ->setParameter('id', $topic->id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
