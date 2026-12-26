<?php

namespace App\Entity;

use App\Enum\AgentRunStatus;
use App\Repository\AgentRunRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Ein konkreter Modell-Ausfuehrungsversuch eines Tasks.
 * Ein Retry erzeugt einen NEUEN Run statt das alte Ergebnis zu ueberschreiben.
 */
#[ORM\Entity(repositoryClass: AgentRunRepository::class)]
#[ORM\Index(columns: ['task_id', 'attempt'])]
class AgentRun
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public AgentTask $task;

    #[ORM\Column]
    public int $attempt = 1;

    #[ORM\Column(length: 50)]
    public string $provider = 'mistral';

    #[ORM\Column(length: 100)]
    public string $model = '';

    #[ORM\Column(length: 20, enumType: AgentRunStatus::class)]
    public AgentRunStatus $status = AgentRunStatus::Queued;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $finishedAt = null;

    #[ORM\Column(type: 'text', nullable: true)]
    public ?string $error = null;

    public function __construct()
    {
        $this->startedAt = new \DateTimeImmutable();
    }
}
