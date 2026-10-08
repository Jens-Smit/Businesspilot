<?php

namespace App\Repository;

use App\Entity\EmailTemplate;
use App\Enum\MailType;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<EmailTemplate> */
class EmailTemplateRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, EmailTemplate::class);
    }

    /** @return list<EmailTemplate> */
    public function findActive(MailType $type): array
    {
        return $this->findBy(['type' => $type, 'active' => true], ['id' => 'ASC']);
    }
}
