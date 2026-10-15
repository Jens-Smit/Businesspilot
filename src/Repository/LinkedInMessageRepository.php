<?php

namespace App\Repository;

use App\Entity\LinkedInMessage;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<LinkedInMessage> */
class LinkedInMessageRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, LinkedInMessage::class);
    }

    /** @return list<LinkedInMessage> */
    public function findByConversation(?string $conversationUrn): array
    {
        return $this->createQueryBuilder('m')
            ->andWhere('m.conversationUrn = :urn')->setParameter('urn', $conversationUrn)
            ->orderBy('m.createdAt', 'ASC')
            ->getQuery()
            ->getResult();
    }

    /** @return list<array{key: string, urn: string|null, name: string|null, last: LinkedInMessage, count: int}> */
    public function findConversations(): array
    {
        $rows = $this->createQueryBuilder('m')
            ->orderBy('m.createdAt', 'DESC')
            ->getQuery()
            ->getResult();

        $map = [];
        foreach ($rows as $msg) {
            $key = $msg->conversationUrn ?: $msg->participantUrn;
            if (!isset($map[$key])) {
                $map[$key] = ['key' => $key, 'urn' => $msg->conversationUrn, 'name' => $msg->participantName, 'last' => $msg, 'count' => 0];
            }
            ++$map[$key]['count'];
            if ($msg->createdAt > $map[$key]['last']->createdAt) {
                $map[$key]['last'] = $msg;
            }
        }

        return array_values($map);
    }
}
