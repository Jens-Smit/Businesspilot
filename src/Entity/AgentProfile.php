<?php

namespace App\Entity;

use App\Repository\AgentProfileRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Fachliche Agent-Definition (Registry).
 *
 * Profile sind Datenbankeintraege, KEIN ausfuehrbarer Code: Die Runtime loest
 * einen Profil-Schluessel nur gegen eine feste Allowlist bestehender
 * Symfony-AI-Agent-Services auf (AgentRegistry). Versionen sind unveraenderbar.
 */
#[ORM\Entity(repositoryClass: AgentProfileRepository::class)]
#[ORM\UniqueConstraint(columns: ['agent_key'])]
class AgentProfile
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    /** Technischer Schluessel, identisch zum Allowlist-Eintrag der Runtime (z. B. "analyst") */
    #[ORM\Column(length: 50)]
    #[Assert\NotBlank]
    public string $agentKey = '';

    #[ORM\Column(length: 150)]
    public string $name = '';

    #[ORM\Column(length: 500, nullable: true)]
    public ?string $description = null;

    #[ORM\Column]
    public bool $enabled = true;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    /** Aktive Version (unveraenderbar, laufende Meetings behalten ihren Stand) */
    #[ORM\OneToOne(cascade: ['persist'])]
    #[ORM\JoinColumn(nullable: true)]
    public ?AgentProfileVersion $activeVersion = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
