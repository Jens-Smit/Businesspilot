<?php

namespace App\Entity;

use App\Enum\MeetingMessageType;
use App\Repository\MeetingMessageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Persistente Chat-Nachricht in einem Meeting.
 */
#[ORM\Entity(repositoryClass: MeetingMessageRepository::class)]
#[ORM\Index(columns: ['meeting_id', 'created_at'])]
class MeetingMessage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public Meeting $meeting;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    public ?MeetingParticipant $participant = null;

    #[ORM\Column(length: 20, enumType: MeetingMessageType::class)]
    public MeetingMessageType $messageType = MeetingMessageType::User;

    #[ORM\Column(type: Types::TEXT)]
    public string $content = '';

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    /** Antwort-Bezug auf eine andere Nachricht im selben Meeting */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    public ?MeetingMessage $replyTo = null;

    /**
     * Zusatzdaten (z. B. Agent-Key ohne Teilnehmer-Eintrag, Hinweise), niemals Secrets
     *
     * @var array<string, mixed>
     */
    #[ORM\Column(nullable: true)]
    public array $metadata = [];

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
