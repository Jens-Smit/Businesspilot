<?php

namespace App\Entity;

use App\Enum\MailDirection;
use App\Enum\MailStatus;
use App\Enum\MailType;
use App\Enum\Sentiment;
use App\Repository\EmailMessageRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EmailMessageRepository::class)]
#[ORM\Index(columns: ['message_id'])]
#[ORM\Index(columns: ['status', 'direction'])]
class EmailMessage
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'emails')]
    #[ORM\JoinColumn(nullable: true, onDelete: 'CASCADE')]
    public ?Customer $customer = null;

    #[ORM\Column(length: 20, enumType: MailDirection::class)]
    public MailDirection $direction = MailDirection::Outbound;

    #[ORM\Column(length: 20, enumType: MailStatus::class)]
    public MailStatus $status = MailStatus::Draft;

    #[ORM\Column(length: 20, enumType: MailType::class)]
    public MailType $type = MailType::Manual;

    #[ORM\Column(length: 500)]
    #[Assert\NotBlank(message: 'Bitte einen Betreff angeben.')]
    public string $subject = '';

    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Der Nachrichtentext darf nicht leer sein.')]
    public string $body = '';

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $fromAddress = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Email(message: 'Ungültige Empfängeradresse.')]
    public ?string $toAddress = null;

    /** Message-ID ohne spitze Klammern */
    #[ORM\Column(length: 255, nullable: true)]
    public ?string $messageId = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $inReplyTo = null;

    /** Name der verwendeten Vorlage (für A/B-Auswertung) */
    #[ORM\Column(length: 150, nullable: true)]
    public ?string $variant = null;

    #[ORM\Column(options: ['default' => 0])]
    public int $followUpNumber = 0;

    #[ORM\Column(options: ['default' => false])]
    public bool $aiGenerated = false;

    #[ORM\Column(length: 30, nullable: true, enumType: Sentiment::class)]
    public ?Sentiment $sentiment = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $aiSummary = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $sentAt = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $receivedAt = null;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $readAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function isDraft(): bool
    {
        return MailStatus::Draft === $this->status;
    }

    public function isInbound(): bool
    {
        return MailDirection::Inbound === $this->direction;
    }

    public function date(): \DateTimeImmutable
    {
        return $this->receivedAt ?? $this->sentAt ?? $this->createdAt;
    }
}
