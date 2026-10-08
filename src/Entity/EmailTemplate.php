<?php

namespace App\Entity;

use App\Enum\MailType;
use App\Repository\EmailTemplateRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: EmailTemplateRepository::class)]
class EmailTemplate
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 150, unique: true)]
    #[Assert\NotBlank]
    public string $name = '';

    /** acquisition oder followup */
    #[ORM\Column(length: 20, enumType: MailType::class)]
    public MailType $type = MailType::Acquisition;

    /** Betreff-Vorgabe / Beispiel */
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    public string $subject = '';

    /** Beispieltext / Struktur. Die KI individualisiert ihn je Kunde. */
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank]
    public string $body = '';

    /** Zusatzanweisungen an die KI (Tonalität, Fokus, Länge ...) */
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $instructions = null;

    #[ORM\Column(options: ['default' => true])]
    public bool $active = true;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }
}
