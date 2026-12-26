<?php

namespace App\Repository;

use App\Entity\AgentEvent;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<AgentEvent> */
class AgentEventRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, AgentEvent::class);
    }

    /** Naechste fortlaufende Sequenznummer fuer ein Meeting (per MAX-Query). */
    public function nextSequence(int $meetingId): int
    {
        $max = $this->createQueryBuilder('e')
            ->select('MAX(e.sequence)')
            ->where('e.meeting = :meetingId')
            ->setParameter('meetingId', $meetingId)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $max + 1;
    }
}
