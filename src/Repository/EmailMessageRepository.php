<?php

namespace App\Repository;

use App\Entity\Customer;
use App\Entity\EmailMessage;
use App\Enum\MailDirection;
use App\Enum\MailStatus;
use App\Enum\MailType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use SortDirection;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<EmailMessage> */
class EmailMessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmailMessage::class);
    }

    /** @return list<EmailMessage> */
    public function findByBox(string $box): array
    {
        $qb = $this->createQueryBuilder('m')->leftJoin('m.customer', 'c')->addSelect('c');

        return match ($box) {
            'drafts' => $qb->andWhere('m.status = :s')->setParameter('s', MailStatus::Draft->value)
                ->orderBy('m.createdAt', SortDirection::Descending)->getQuery()->getResult(),
            'sent' => $qb->andWhere('m.status = :s')->setParameter('s', MailStatus::Sent->value)
                ->orderBy('m.sentAt', SortDirection::Descending)->getQuery()->getResult(),
            default => $qb->andWhere('m.direction = :d')->setParameter('d', MailDirection::Inbound->value)
                ->orderBy('m.receivedAt', SortDirection::Descending)->getQuery()->getResult(),
        };
    }

    public function countUnread(): int
    {
        return (int) $this->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->andWhere('m.direction = :d')->setParameter('d', MailDirection::Inbound->value)
            ->andWhere('m.readAt IS NULL')
            ->getQuery()->getSingleScalarResult();
    }

    public function countDrafts(?MailType $type = null): int
    {
        $qb = $this->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->andWhere('m.status = :s')->setParameter('s', MailStatus::Draft->value);
        if ($type) {
            $qb->andWhere('m.type = :t')->setParameter('t', $type->value);
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }

    public function countSentSince(\DateTimeImmutable $since): int
    {
        return (int) $this->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->andWhere('m.status = :s')->setParameter('s', MailStatus::Sent->value)
            ->andWhere('m.sentAt >= :since')->setParameter('since', $since)
            ->getQuery()->getSingleScalarResult();
    }

    public function existsMessageId(string $messageId): bool
    {
        return null !== $this->createQueryBuilder('m')
            ->select('m.id')
            ->andWhere('m.messageId = :id')->setParameter('id', $messageId)
            ->setMaxResults(1)
            ->getQuery()->getOneOrNullResult();
    }

    /** Heute erzeugte ausgehende Mails (Entwurf oder gesendet) eines Typs */
    public function countCreatedSince(MailType $type, \DateTimeImmutable $since): int
    {
        return (int) $this->createQueryBuilder('m')
            ->select('COUNT(m.id)')
            ->andWhere('m.direction = :d')->setParameter('d', MailDirection::Outbound->value)
            ->andWhere('m.type = :t')->setParameter('t', $type->value)
            ->andWhere('m.createdAt >= :since')->setParameter('since', $since)
            ->getQuery()->getSingleScalarResult();
    }

    /** @return list<EmailMessage> */
    public function findSentOutbound(): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.direction = :d')->setParameter('d', MailDirection::Outbound->value)
            ->andWhere('m.status = :s')->setParameter('s', MailStatus::Sent->value)
            ->andWhere('m.type IN (:types)')->setParameter('types', [MailType::Acquisition->value, MailType::FollowUp->value])
            ->andWhere('m.customer IS NOT NULL')
            ->andWhere('m.sentAt IS NOT NULL')
            ->orderBy('m.sentAt', SortDirection::Ascending)
            ->getQuery()->getResult();
    }

    /** @return list<EmailMessage> */
    public function findInboundWithCustomer(): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.direction = :d')->setParameter('d', MailDirection::Inbound->value)
            ->andWhere('m.customer IS NOT NULL')
            ->getQuery()->getResult();
    }

    /** @return list<EmailMessage> */
    public function findLatestInbound(int $limit = 6): array
    {
        return $this->createQueryBuilder('m')
            ->leftJoin('m.customer', 'c')->addSelect('c')
            ->andWhere('m.direction = :d')->setParameter('d', MailDirection::Inbound->value)
            ->orderBy('m.receivedAt', SortDirection::Descending)
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    /** @return list<EmailMessage> */
    public function findThread(Customer $customer, int $limit = 6): array
    {
        $rows = $this->createQueryBuilder('m')
            ->andWhere('m.customer = :c')->setParameter('c', $customer)
            ->andWhere('m.status != :draft')->setParameter('draft', MailStatus::Draft->value)
            ->orderBy('m.createdAt', SortDirection::Descending)
            ->setMaxResults($limit)
            ->getQuery()->getResult();

        return array_reverse($rows);
    }
}
