<?php

namespace App\Entity;

use App\Repository\LinkedInAccountRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LinkedInAccountRepository::class)]
class LinkedInAccount
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    /** URN des verbundenen Mitglieds, z. B. urn:li:person:XXXX */
    #[ORM\Column(length: 255, unique: true)]
    public string $memberUrn = '';

    #[ORM\Column(length: 255)]
    public string $name = '';

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $headline = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $email = null;

    #[ORM\Column(type: Types::TEXT)]
    public string $accessToken = '';

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $refreshToken = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $expiresAt = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $scopes = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    /** @var Collection<int, LinkedInPost> */
    #[ORM\OneToMany(targetEntity: LinkedInPost::class, mappedBy: 'account', cascade: ['remove'])]
    public Collection $posts;

    /** @var Collection<int, LinkedInMessage> */
    #[ORM\OneToMany(targetEntity: LinkedInMessage::class, mappedBy: 'account', cascade: ['remove'])]
    public Collection $messages;

    /** @var Collection<int, LinkedInInvitation> */
    #[ORM\OneToMany(targetEntity: LinkedInInvitation::class, mappedBy: 'account', cascade: ['remove'])]
    public Collection $invitations;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->posts = new ArrayCollection();
        $this->messages = new ArrayCollection();
        $this->invitations = new ArrayCollection();
    }

    public function isExpired(): bool
    {
        return null === $this->expiresAt || new \DateTimeImmutable() >= $this->expiresAt;
    }
}
