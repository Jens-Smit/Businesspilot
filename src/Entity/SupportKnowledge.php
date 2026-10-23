<?php

namespace App\Entity;

use App\Repository\SupportKnowledgeRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Wissensbasis des Support Pilots. Quelle ist primär das GastroOS_help-Repository
 * (help-content.json, per Sync), ergänzt um hier gepflegte Eintraege.
 */
#[ORM\Entity(repositoryClass: SupportKnowledgeRepository::class)]
#[ORM\UniqueConstraint(columns: ['external_id'])]
class SupportKnowledge
{
    public const SOURCE_MANUAL = 'manual';
    public const SOURCE_HELP_REPO = 'gastroos_help';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    public string $title = '';

    #[ORM\Column(length: 150, nullable: true)]
    public ?string $category = null;

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    public string $content = '';

    /** Angeheftete Eintraege fliessen immer in jeden KI-Prompt ein */
    #[ORM\Column(options: ['default' => false])]
    public bool $pinned = false;

    /** manual = hier gepflegt, gastroos_help = aus dem GastroOS_help-Repository synchronisiert */
    #[ORM\Column(length: 30, options: ['default' => 'manual'])]
    public string $source = self::SOURCE_MANUAL;

    /** ID aus der Quelle (z. B. Kategorie/Guide aus help-content.json) fuer den Abgleich beim Sync */
    #[ORM\Column(length: 255, nullable: true)]
    public ?string $externalId = null;

    #[ORM\Column]
    public \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $this->updatedAt = new \DateTimeImmutable();
    }
}
