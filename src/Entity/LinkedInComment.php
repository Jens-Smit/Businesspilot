<?php

namespace App\Entity;

use App\Repository\LinkedInCommentRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: LinkedInCommentRepository::class)]
class LinkedInComment
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    public LinkedInPost $post;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $urn = null;

    #[ORM\Column(length: 255)]
    public string $authorName = '';

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $authorUrn = null;

    #[ORM\Column(type: Types::TEXT)]
    public string $content = '';

    #[ORM\Column(options: ['default' => false])]
    public bool $replied = false;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $ourReply = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $repliedAt = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
