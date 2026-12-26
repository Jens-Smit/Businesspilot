<?php

namespace App\Entity;

use App\Enum\AgentTaskStatus;
use App\Repository\AgentTaskRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Geplante oder ausgefuehrte Teilaufgabe eines Meetings, gebunden an einen
 * Agenten (Profil). Abhaengigkeiten werden vor Ausführung auf Zyklen geprueft.
 */
#[ORM\Entity(repositoryClass: AgentTaskRepository::class)]
#[ORM\Index(columns: ['meeting_id', 'status'])]
class AgentTask
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public Meeting $meeting;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public AgentProfile $agent;

    /** Technischer Schluessel innerhalb des Meetings (aus dem validierten Plan) */
    #[ORM\Column(length: 100)]
    public string $taskKey = '';

    #[ORM\Column(length: 255)]
    public string $title = '';

    #[ORM\Column(type: Types::TEXT)]
    public string $instructions = '';

    #[ORM\Column(length: 20, enumType: AgentTaskStatus::class)]
    public AgentTaskStatus $status = AgentTaskStatus::Planned;

    #[ORM\Column(nullable: true)]
    public ?int $priority = null;

    /** @var Collection<int, self> */
    #[ORM\ManyToMany(targetEntity: self::class)]
    #[ORM\JoinTable(name: 'agent_task_dependency')]
    private Collection $dependsOn;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $result = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $error = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    /** Eindeutiger Ausfuehrungsschluessel fuer Idempotenz */
    #[ORM\Column(length: 64, nullable: true)]
    public ?string $executionKey = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->dependsOn = new ArrayCollection();
    }

    /** @return list<self> */
    public function getDependencies(): array
    {
        return $this->dependsOn->toArray();
    }

    public function addDependency(self $task): void
    {
        if (!$this->dependsOn->contains($task)) {
            $this->dependsOn->add($task);
        }
    }
}
