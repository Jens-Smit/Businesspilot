<?php

namespace App\Entity;

use App\Enum\SupportPriority;
use App\Enum\SupportTicketStatus;
use App\Repository\SupportTicketRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SupportTicketRepository::class)]
#[ORM\Index(columns: ['status'])]
#[ORM\Index(columns: ['requester_email'])]
class SupportTicket
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    /** Verknuepfter Kunde aus dem Vertriebs-Stamm (optional) */
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: true, onDelete: 'SET NULL')]
    public ?Customer $customer = null;

    #[ORM\Column(length: 500)]
    #[Assert\NotBlank(message: 'Bitte einen Betreff angeben.')]
    public string $subject = '';

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Email(message: 'Ungueltige Absenderadresse.')]
    public string $requesterEmail = '';

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $requesterName = null;

    #[ORM\Column(length: 20, enumType: SupportTicketStatus::class)]
    public SupportTicketStatus $status = SupportTicketStatus::New;

    #[ORM\Column(length: 20, enumType: SupportPriority::class)]
    public SupportPriority $priority = SupportPriority::Normal;

    /** Zustaendig fuer die Bearbeitung (freies Textfeld, z. B. Name des Supporters) */
    #[ORM\Column(length: 100, nullable: true)]
    public ?string $assignee = null;

    /** Von der KI erkannter Themenbereich */
    #[ORM\Column(length: 100, nullable: true)]
    public ?string $aiCategory = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $aiSummary = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    #[ORM\Column]
    public \DateTimeImmutable $updatedAt;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $closedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function isOpen(): bool
    {
        return !\in_array($this->status, [SupportTicketStatus::Resolved, SupportTicketStatus::Closed], true);
    }

    public function requester(): string
    {
        return $this->requesterName ? $this->requesterName.' <'.$this->requesterEmail.'>' : $this->requesterEmail;
    }
}
