<?php

namespace App\Entity;

use App\Enum\LinkedInInvitationStatus;
use App\Repository\LinkedInInvitationRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LinkedInInvitationRepository::class)]
class LinkedInInvitation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    public LinkedInAccount $account;

    /** URN des einzuladenden Kontakts (urn:li:person:XXXX) */
    #[ORM\Column(length: 255)]
    public string $targetUrn = '';

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $targetName = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $note = null;

    #[ORM\Column(length: 20, enumType: LinkedInInvitationStatus::class)]
    public LinkedInInvitationStatus $status = LinkedInInvitationStatus::Pending;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $error = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $sentAt = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
