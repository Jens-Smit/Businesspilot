<?php

namespace App\Repository;

use App\Entity\SupportIssueDraft;
use App\Entity\SupportTicket;
use App\Enum\SupportIssueStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<SupportIssueDraft> */
class SupportIssueDraftRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SupportIssueDraft::class);
    }

    public function hasPending(SupportTicket $ticket): bool
    {
        return null !== $this->findOneBy(['ticket' => $ticket, 'status' => SupportIssueStatus::PendingApproval]);
    }

    public function countPending(): int
    {
        return $this->count(['status' => SupportIssueStatus::PendingApproval]);
    }

    /** @return list<SupportIssueDraft> */
    public function findPending(): array
    {
        return $this->findBy(['status' => SupportIssueStatus::PendingApproval], ['createdAt' => 'ASC']);
    }

    /** @return list<SupportIssueDraft> */
    public function findByTicket(SupportTicket $ticket): array
    {
        return $this->findBy(['ticket' => $ticket], ['createdAt' => 'DESC']);
    }
}
