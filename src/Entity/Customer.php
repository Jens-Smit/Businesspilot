<?php

namespace App\Entity;

use App\Enum\LeadStatus;
use App\Repository\CustomerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: CustomerRepository::class)]
#[ORM\Index(columns: ['status'])]
class Customer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Bitte einen Unternehmensnamen angeben.')]
    public string $company = '';

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $contactName = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Email(message: 'Ungültige E-Mail-Adresse.')]
    public ?string $contactEmail = null;

    #[ORM\Column(length: 100, nullable: true)]
    public ?string $phone = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $website = null;

    #[ORM\Column(length: 255, nullable: true)]
    public ?string $street = null;

    #[ORM\Column(length: 20, nullable: true)]
    public ?string $zip = null;

    #[ORM\Column(length: 150, nullable: true)]
    public ?string $city = null;

    #[ORM\Column(length: 100, nullable: true)]
    public ?string $country = 'Deutschland';

    #[ORM\Column(length: 150, nullable: true)]
    public ?string $industry = null;

    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero]
    public ?int $employeeCount = null;

    /** Sitzplätze / Arbeitsplätze */
    #[ORM\Column(nullable: true)]
    #[Assert\PositiveOrZero]
    public ?int $seats = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $description = null;

    /** Digitalisierungsquote in Prozent (0-100) */
    #[ORM\Column(nullable: true)]
    #[Assert\Range(min: 0, max: 100)]
    public ?int $digitalizationRate = null;

    /** Lead-Bewertung 0-100 */
    #[ORM\Column(options: ['default' => 0])]
    #[Assert\Range(min: 0, max: 100)]
    public int $leadScore = 0;

    #[ORM\Column(length: 20, enumType: LeadStatus::class)]
    public LeadStatus $status = LeadStatus::New;

    #[ORM\Column(length: 150, nullable: true)]
    public ?string $source = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    public ?string $notes = null;

    /** Kunde möchte nicht (mehr) kontaktiert werden */
    #[ORM\Column(options: ['default' => false])]
    public bool $optOut = false;

    #[ORM\Column(options: ['default' => 0])]
    public int $followUpCount = 0;

    #[ORM\Column(nullable: true)]
    public ?\DateTimeImmutable $lastContactedAt = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    /** @var Collection<int, EmailMessage> */
    #[ORM\OneToMany(targetEntity: EmailMessage::class, mappedBy: 'customer', cascade: ['remove'])]
    #[ORM\OrderBy(['createdAt' => 'ASC'])]
    public Collection $emails;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->emails = new ArrayCollection();
    }

    public function fullAddress(): string
    {
        $line2 = trim(($this->zip ?? '').' '.($this->city ?? ''));

        return implode(', ', array_filter([$this->street, $line2, $this->country]));
    }
}
