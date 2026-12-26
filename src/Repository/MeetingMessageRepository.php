<?php

namespace App\Repository;

use App\Entity\Meeting;
use App\Entity\MeetingMessage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<MeetingMessage> */
class MeetingMessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, MeetingMessage::class);
    }

    /** @return list<MeetingMessage> chronologisch */
    public function findThread(Meeting $meeting, int $limit = 200): array
    {
        return $this->createQueryBuilder('m')
            ->where('m.meeting = :meeting')
            ->setParameter('meeting', $meeting)
            ->orderBy('m.createdAt', 'ASC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
