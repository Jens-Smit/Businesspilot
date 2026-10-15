<?php

namespace App\Entity;

use App\Repository\LinkedInPostRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LinkedInPostRepository::class)]
class LinkedInPost
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    public LinkedInAccount $account;

    /** URN des Beitrags nach dem Veröffentlichen, z. B. urn:li:share:XXXX */
    #[ORM\Column(length: 255, nullable: true, unique: true)]
    public ?string $urn = null;

    #[ORM\Column(type: Types::TEXT)]
    public string $content = '';

    #[ORM\Column(options: ['default' => false])]
    public bool $published = false;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $error = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $postedAt = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    /** @var Collection<int, LinkedInComment> */
    #[ORM\OneToMany(targetEntity: LinkedInComment::class, mappedBy: 'post', cascade: ['remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['createdAt' => 'ASC'])]
    public Collection $comments;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->comments = new ArrayCollection();
    }
}
