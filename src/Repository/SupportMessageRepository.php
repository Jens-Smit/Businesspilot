<?php

namespace App\Repository;

use App\Entity\SupportMessage;
use App\Entity\SupportTicket;
use App\Enum\SupportMessageDirection;
use App\Enum\SupportMessageStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<SupportMessage> */
class SupportMessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, SupportMessage::class);
    }

    public function existsMessageId(string $messageId): bool
    {
        return null !== $this->findOneBy(['messageId' => $messageId]);
    }

    /** @return list<SupportMessage> die letzten $limit Nachrichten des Tickets, aelteste zuerst */
    public function findThread(SupportTicket $ticket, int $limit = 50): array
    {
        $all = $this->findBy(['ticket' => $ticket], ['createdAt' => 'ASC']);

        return \array_slice($all, -$limit);
    }

    public function findLatestInbound(SupportTicket $ticket): ?SupportMessage
    {
        return $this->findOneBy(
            ['ticket' => $ticket, 'direction' => SupportMessageDirection::Inbound],
            ['createdAt' => 'DESC'],
        );
    }

    public function hasPendingReply(SupportTicket $ticket): bool
    {
        return null !== $this->findOneBy(['ticket' => $ticket, 'status' => SupportMessageStatus::PendingApproval]);
    }

    public function findPendingByTicket(SupportTicket $ticket): ?SupportMessage
    {
        return $this->findOneBy(
            ['ticket' => $ticket, 'status' => SupportMessageStatus::PendingApproval],
            ['createdAt' => 'DESC'],
        );
    }

    public function countPending(): int
    {
        return $this->count(['status' => SupportMessageStatus::PendingApproval]);
    }

    /** @return list<SupportMessage> */
    public function findPending(): array
    {
        return $this->findBy(['status' => SupportMessageStatus::PendingApproval], ['createdAt' => 'ASC']);
    }
}
