<?php

namespace App\Entity;

use App\Enum\MarketingChannel;
use App\Enum\MarketingPostStatus;
use App\Repository\MarketingPostRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Konkreter Marketing-Beitrag (LinkedIn-Post oder Blogpost).
 * Wird von der KI aus einem Themen-Vorschlag erzeugt, im Preview-
 * Dashboard geprüft, per Prompt angepasst und vom User freigegeben.
 * Veröffentlicht wird ausschließlich der Scheduler zum Ausführungsdatum
 * bzw. der Retry-Button im Marketing-Dashboard (Post + CSRF-Token).
 */
#[ORM\Entity(repositoryClass: MarketingPostRepository::class)]
#[ORM\Index(columns: ['status'])]
#[ORM\Index(columns: ['planned_at'])]
class MarketingPost
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    public ?MarketingTopic $topic = null;

    #[ORM\Column(length: 20, enumType: MarketingChannel::class)]
    public MarketingChannel $channel = MarketingChannel::Blog;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Bitte einen Titel angeben.')]
    public string $title = '';

    /** LinkedIn: Klartext; Blog: HTML-Inhalt */
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Der Inhalt darf nicht leer sein.')]
    public string $content = '';

    /** Bildbeschreibung für die Bildgenerierung (Pollinations) */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $imagePrompt = null;

    /** Relativer Pfad unter public/ (z. B. uploads/marketing/xyz.jpg) */
    #[ORM\Column(length: 255, nullable: true)]
    public ?string $imageUrl = null;

    /** Ausführungsdatum: Veröffentlichung durch den Scheduler */
    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $plannedAt = null;

    #[ORM\Column(length: 20, enumType: MarketingPostStatus::class)]
    public MarketingPostStatus $status = MarketingPostStatus::Draft;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $publishedAt = null;

    /** Fehlermeldung des letzten Veröffentlichungsversuchs */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $errorMessage = null;

    /** URL des veröffentlichten Beitrags (Blog-Frontend bzw. LinkedIn-URN) */
    #[ORM\Column(length: 500, nullable: true)]
    public ?string $publishedUrl = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    #[ORM\Column]
    public \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function isDraft(): bool
    {
        return MarketingPostStatus::Draft === $this->status;
    }
}
