<?php

namespace App\Entity;

use App\Repository\AiInsightRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AiInsightRepository::class)]
class AiInsight
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    /** Zusammenfassung + Erkenntnisse (Klartext) */
    #[ORM\Column(type: Types::TEXT)]
    public string $content = '';

    /** @var array{name?: string, subject?: string, body?: string}|null */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    public ?array $suggestedTemplate = null;

    #[ORM\Column(options: ['default' => false])]
    public bool $suggestionAdopted = false;

    /** @var array<string, mixed>|null */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    public ?array $statsSnapshot = null;

    #[ORM\Column(options: ['default' => true])]
    public bool $active = true;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
