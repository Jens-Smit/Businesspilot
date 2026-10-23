<?php

namespace App\Entity;

use App\Enum\SupportIssueStatus;
use App\Repository\SupportIssueDraftRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Entwurf eines GitHub-Issues aus einer Support-Anfrage.
 * Erstellt wird das Issue ausschliesslich nach Freigabe durch den User im Support-Dashboard.
 */
#[ORM\Entity(repositoryClass: SupportIssueDraftRepository::class)]
class SupportIssueDraft
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    public SupportTicket $ticket;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Bitte einen Issue-Titel angeben.')]
    public string $title = '';

    /** Beschreibung als Markdown */
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Bitte eine Beschreibung angeben.')]
    public string $body = '';

    /** @var list<string> */
    #[ORM\Column(type: Types::JSON)]
    public array $labels = [];

    /** bug | improvement */
    #[ORM\Column(length: 30, nullable: true)]
    public ?string $issueType = null;

    #[ORM\Column(length: 30, enumType: SupportIssueStatus::class)]
    public SupportIssueStatus $status = SupportIssueStatus::PendingApproval;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $githubUrl = null;

    #[ORM\Column(nullable: true)]
    public ?int $githubNumber = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $decidedAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
