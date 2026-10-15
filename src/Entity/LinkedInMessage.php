<?php

namespace App\Entity;

use App\Enum\LinkedInDirection;
use App\Repository\LinkedInMessageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LinkedInMessageRepository::class)]
class LinkedInMessage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    public LinkedInAccount $account;

    #[ORM\Column(length: 20, enumType: LinkedInDirection::class)]
    public LinkedInDirection $direction = LinkedInDirection::Outbound;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $conversationUrn = null;

    /** URN des Kontakts (urn:li:person:XXXX) */
    #[ORM\Column(length: 255)]
    public string $participantUrn = '';

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $participantName = null;

    #[ORM\Column(type: Types::TEXT)]
    public string $content = '';

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $sentAt = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
