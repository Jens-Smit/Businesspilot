<?php

namespace App\Entity;

use App\Enum\SupportMessageDirection;
use App\Enum\SupportMessageStatus;
use App\Repository\SupportMessageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SupportMessageRepository::class)]
#[ORM\Index(columns: ['message_id'])]
#[ORM\Index(columns: ['status', 'direction'])]
class SupportMessage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    public SupportTicket $ticket;

    #[ORM\Column(length: 20, enumType: SupportMessageDirection::class)]
    public SupportMessageDirection $direction = SupportMessageDirection::Inbound;

    #[ORM\Column(length: 30, enumType: SupportMessageStatus::class)]
    public SupportMessageStatus $status = SupportMessageStatus::Received;

    #[ORM\Column(length: 500)]
    #[Assert\NotBlank(message: 'Bitte einen Betreff angeben.')]
    public string $subject = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Der Nachrichtentext darf nicht leer sein.')]
    public string $body = '';

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $fromAddress = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Email(message: 'Ungueltige Empfaengeradresse.')]
    public ?string $toAddress = null;

    /** Message-ID ohne spitze Klammern */
    #[ORM\Column(length: 255, nullable: true)]
    public ?string $messageId = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $inReplyTo = null;

    #[ORM\Column(options: ['default' => false])]
    public bool $aiGenerated = false;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $sentAt = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $readAt = null;

    /** Zeitpunkt der Freigabe-Entscheidung (gesendet oder abgelehnt) */
    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $decidedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function isInbound(): bool
    {
        return SupportMessageDirection::Inbound === $this->direction;
    }

    public function isPending(): bool
    {
        return SupportMessageStatus::PendingApproval === $this->status;
    }
}
