<?php

namespace App\Entity;

use App\Enum\ToolRiskLevel;
use App\Repository\AgentToolGrantRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Erlaubnis eines Agent-Profils, ein bestimmtes Tool zu nutzen.
 * Berechtigungen werden serverseitig geprueft, nicht im Prompt.
 */
#[ORM\Entity(repositoryClass: AgentToolGrantRepository::class)]
#[ORM\UniqueConstraint(columns: ['profile_id', 'tool_key'])]
class AgentToolGrant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public AgentProfile $profile;

    #[ORM\Column(length: 100)]
    public string $toolKey = '';

    #[ORM\Column(length: 30, enumType: ToolRiskLevel::class)]
    public ToolRiskLevel $riskLevel = ToolRiskLevel::Read;

    /** Bei riskanten Stufen: Ausfuehrung nur nach menschlicher Freigabe */
    #[ORM\Column]
    public bool $approvalRequired = false;

    #[ORM\Column]
    public bool $enabled = true;
}
