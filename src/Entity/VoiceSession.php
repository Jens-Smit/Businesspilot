<?php

namespace App\Entity;

use App\Enum\VoiceSessionStatus;
use App\Repository\VoiceSessionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Eine Sprachsitzung: Aufnahme, Transkriptionszustand und (vor der Ausfuehrung
 * pruefbares) Transkript. Audio-Rohdaten werden nach Transkription geloescht
 * (Retention-Policy), das Transkript bleibt als Meeting-Nachricht dokumentiert.
 */
#[ORM\Entity(repositoryClass: VoiceSessionRepository::class)]
#[ORM\Index(columns: ['meeting_id', 'status'])]
class VoiceSession
{
    public const MAX_BYTES = 5_242_880; // 5 MiB
    public const ALLOWED_MIME = ['audio/webm', 'audio/ogg', 'audio/wav', 'audio/mpeg', 'audio/mp4', 'video/webm'];

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public Meeting $meeting;

    #[ORM\Column(length: 20, enumType: VoiceSessionStatus::class)]
    public VoiceSessionStatus $status = VoiceSessionStatus::Recorded;

    /** Zufaelliger, nicht erratbarer Dateiname im sicheren var/-Bereich; nach Transkription geloescht */
    #[ORM\Column(length: 100, nullable: true)]
    public ?string $audioFile = null;

    #[ORM\Column(length: 50, nullable: true)]
    public ?string $mimeType = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $transcript = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $transcribedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
