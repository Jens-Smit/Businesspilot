<?php

namespace App\Entity;

use App\Repository\ProductKnowledgeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ProductKnowledgeRepository::class)]
class ProductKnowledge
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    public string $title = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    public string $content = '';

    /** Angeheftete Einträge fließen immer in jeden KI-Prompt ein */
    #[ORM\Column(options: ['default' => false])]
    public bool $pinned = false;

    #[ORM\Column]
    public \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
