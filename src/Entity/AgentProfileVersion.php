<?php

namespace App\Entity;

use App\Repository\AgentProfileVersionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Unveraenderbarer Versionsstand eines Agent-Profils.
 * Ein neuer Stand erzeugt immer eine neue Version; laufende Meetings
 * referenzieren weiterhin die Version, mit der sie gestartet wurden.
 */
#[ORM\Entity(repositoryClass: AgentProfileVersionRepository::class)]
class AgentProfileVersion
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_TESTING = 'testing';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_RETIRED = 'retired';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public AgentProfile $profile;

    #[ORM\Column]
    public int $version = 1;

    #[ORM\Column(type: Types::TEXT)]
    public string $systemPrompt = '';

    #[ORM\Column(length: 50)]
    public string $provider = 'mistral';

    #[ORM\Column(length: 100)]
    public string $model = 'mistral-small-latest';

    #[ORM\Column(nullable: true)]
    public ?float $temperature = null;

    #[ORM\Column(nullable: true)]
    public ?int $maxSteps = null;

    #[ORM\Column(length: 20)]
    public string $status = self::STATUS_DRAFT;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $approvedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
