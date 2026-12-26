<?php

namespace App\Entity;

use App\Enum\MeetingParticipantType;
use App\Repository\MeetingParticipantRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Teilnehmer eines Meetings: Mensch, Agent oder System.
 */
#[ORM\Entity(repositoryClass: MeetingParticipantRepository::class)]
#[ORM\UniqueConstraint(columns: ['meeting_id', 'participant_key'])]
class MeetingParticipant
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public Meeting $meeting;

    /** Technischer Schluessel des Teilnehmers (z. B. Benutzer-ID oder Agent-Key wie "moderator") */
    #[ORM\Column(length: 100)]
    public string $participantKey = '';

    #[ORM\Column(length: 20, enumType: MeetingParticipantType::class)]
    public MeetingParticipantType $participantType = MeetingParticipantType::Agent;

    #[ORM\Column(length: 150)]
    public string $displayName = '';

    /** Funktion im Meeting (z. B. "moderator", "analyst") */
    #[ORM\Column(length: 100)]
    public string $role = '';

    #[ORM\Column]
    public \DateTimeImmutable $joinedAt;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $leftAt = null;

    public function __construct()
    {
        $this->joinedAt = new \DateTimeImmutable();
    }
}
