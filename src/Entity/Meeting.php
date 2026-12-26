<?php

namespace App\Entity;

use App\Enum\MeetingStatus;
use App\Repository\MeetingRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Ein Meeting bzw. ein Arbeitsauftrag: Der Benutzer erhaelt ein Ziel,
 * ein Moderator-Agent strukturiert die Arbeit, Teilnehmer und Nachrichten
 * werden persistent gefuehrt.
 */
#[ORM\Entity(repositoryClass: MeetingRepository::class)]
#[ORM\Index(columns: ['status'])]
class Meeting
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Bitte einen Titel angeben.')]
    #[Assert\Length(max: 255)]
    public string $title = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Bitte das Ziel des Meetings beschreiben.')]
    public string $goal = '';

    #[ORM\Column(length: 20, enumType: MeetingStatus::class)]
    public MeetingStatus $status = MeetingStatus::Created;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public User $createdBy;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $startedAt = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $completedAt = null;

    /**
     * Freie Einstellungen (z. B. Autonomie-Level, Budgets),(JSON)
     *
     * @var array<string, mixed>
     */
    #[ORM\Column(nullable: true)]
    public array $settings = [];

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function isFinished(): bool
    {
        return $this->status->isFinal();
    }
}
