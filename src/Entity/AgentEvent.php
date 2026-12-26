<?php

namespace App\Entity;

use App\Repository\AgentEventRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Unveraenderbare Ereignishistorie eines Meetings.
 * Events werden erst nach Persistierung veroeffentlicht (Realtime-Phase);
 * die Datenbank ist die Wahrheit.
 */
#[ORM\Entity(repositoryClass: AgentEventRepository::class)]
#[ORM\UniqueConstraint(columns: ['meeting_id', 'sequence'])]
class AgentEvent
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public Meeting $meeting;

    /** Fortlaufende Sequenznummer je Meeting (Lueckenloses Replay fuer Realtime) */
    #[ORM\Column]
    public int $sequence = 0;

    #[ORM\Column(length: 100)]
    public string $eventType = '';

    /**
     * Eng begrenzter Payload, keine Secrets
     *
     * @var array<string, mixed>
     */
    #[ORM\Column(type: Types::JSON)]
    public array $payload = [];

    #[ORM\Column]
    public \DateTimeImmutable $occurredAt;

    public function __construct()
    {
        $this->occurredAt = new \DateTimeImmutable();
    }
}
