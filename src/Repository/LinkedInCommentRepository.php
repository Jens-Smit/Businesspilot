<?php

namespace App\Repository;

use App\Entity\LinkedInComment;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<LinkedInComment> */
class LinkedInCommentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LinkedInComment::class);
    }

    public function existsForPost(int $postId, ?string $urn): bool
    {
        if (null === $urn) {
            return false;
        }

        return (bool) $this->createQueryBuilder('c')
            ->select('c.id')
            ->andWhere('c.post = :post')->setParameter('post', $postId)
            ->andWhere('c.urn = :urn')->setParameter('urn', $urn)
            ->setMaxResults(1)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
