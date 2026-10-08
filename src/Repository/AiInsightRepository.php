<?php

namespace App\Repository;

use App\Entity\AiInsight;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<AiInsight> */
class AiInsightRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AiInsight::class);
    }

    public function findActive(): ?AiInsight
    {
        return $this->findOneBy(['active' => true], ['createdAt' => 'DESC']);
    }
}
