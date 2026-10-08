<?php

namespace App\Repository;

use App\Entity\Customer;
use App\Entity\EmailMessage;
use App\Enum\LeadStatus;
use App\Enum\MailDirection;
use App\Enum\MailStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use SortDirection;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Customer> */
class CustomerRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Customer::class);
    }

    /** @return list<Customer> */
    public function search(?string $q, ?LeadStatus $status, string $sort = 'createdAt', string $dir = 'DESC'): array
    {
        $allowed = ['company', 'city', 'employeeCount', 'seats', 'digitalizationRate', 'leadScore', 'status', 'createdAt', 'lastContactedAt'];
        $sort = \in_array($sort, $allowed, true) ? $sort : 'createdAt';
        $dir = 'ASC' === strtoupper($dir) ? 'ASC' : 'DESC';

        $qb = $this->createQueryBuilder('c');
        if (null !== $q && '' !== trim($q)) {
            $qb->andWhere('LOWER(c.company) LIKE :q OR LOWER(c.contactName) LIKE :q OR LOWER(c.city) LIKE :q OR LOWER(c.contactEmail) LIKE :q OR LOWER(c.industry) LIKE :q')
               ->setParameter('q', '%'.mb_strtolower(trim($q)).'%');
        }
        if (null !== $status) {
            $qb->andWhere('c.status = :s')->setParameter('s', $status->value);
        }

        $direction = 'DESC' === strtoupper((string) $dir) ? SortDirection::Descending : SortDirection::Ascending;

        return $qb->orderBy('c.'.$sort, $direction)->getQuery()->getResult();
    }

    public function findOneByEmail(string $email): ?Customer
    {
        return $this->createQueryBuilder('c')
            ->andWhere('LOWER(c.contactEmail) = :e')
            ->setParameter('e', mb_strtolower(trim($email)))
            ->setMaxResults(1)
            ->getQuery()->getOneOrNullResult();
    }

    public function findOneByCompanyAndCity(string $company, ?string $city): ?Customer
    {
        $qb = $this->createQueryBuilder('c')
            ->andWhere('LOWER(c.company) = :co')
            ->setParameter('co', mb_strtolower(trim($company)))
            ->setMaxResults(1);
        if (null !== $city && '' !== trim($city)) {
            $qb->andWhere('LOWER(c.city) = :ci')->setParameter('ci', mb_strtolower(trim($city)));
        }

        return $qb->getQuery()->getOneOrNullResult();
    }

    /** Neue Leads, die noch nie angeschrieben (auch nicht als Entwurf) wurden */
    public function findForAcquisition(int $limit): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.status = :s')->setParameter('s', LeadStatus::New->value)
            ->andWhere('c.optOut = false')
            ->andWhere('c.contactEmail IS NOT NULL')
            ->andWhere("c.contactEmail != ''")
            ->andWhere('NOT EXISTS (SELECT m.id FROM '.EmailMessage::class.' m WHERE m.customer = c AND m.direction = :out)')
            ->setParameter('out', MailDirection::Outbound->value)
            ->orderBy('c.leadScore', SortDirection::Descending)
            ->addOrderBy('c.createdAt', SortDirection::Ascending)
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    /** Kontaktierte Leads ohne Antwort, deren letzter Kontakt lange genug her ist */
    public function findDueForFollowUp(\DateTimeImmutable $olderThan, int $maxFollowUps, int $limit): array
    {
        return $this->createQueryBuilder('c')
            ->andWhere('c.status = :s')->setParameter('s', LeadStatus::Contacted->value)
            ->andWhere('c.optOut = false')
            ->andWhere('c.contactEmail IS NOT NULL')
            ->andWhere('c.followUpCount < :max')->setParameter('max', $maxFollowUps)
            ->andWhere('c.lastContactedAt IS NOT NULL')
            ->andWhere('c.lastContactedAt <= :before')->setParameter('before', $olderThan)
            ->andWhere('NOT EXISTS (SELECT d.id FROM '.EmailMessage::class.' d WHERE d.customer = c AND d.direction = :out AND d.status = :draft)')
            ->setParameter('out', MailDirection::Outbound->value)
            ->setParameter('draft', MailStatus::Draft->value)
            ->orderBy('c.lastContactedAt', SortDirection::Ascending)
            ->setMaxResults($limit)
            ->getQuery()->getResult();
    }

    /** @return array<string, int> status-value => Anzahl */
    public function countByStatus(): array
    {
        $rows = $this->createQueryBuilder('c')
            ->select('c.status AS status, COUNT(c.id) AS n')
            ->groupBy('c.status')
            ->getQuery()->getArrayResult();

        $out = [];
        foreach ($rows as $row) {
            $key = $row['status'] instanceof \BackedEnum ? $row['status']->value : (string) $row['status'];
            $out[$key] = (int) $row['n'];
        }

        return $out;
    }
}
