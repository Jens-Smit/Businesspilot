<?php

namespace App\Entity;

use App\Repository\MarketingTopicRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * Themen-Vorschlag des Marketing Pilots (Beitragsplan).
 * Wird von der KI aus der GastroOS-Wissensbasis geplant und kann per
 * Prompt im Marketing-Dashboard angepasst werden. Aus jedem Vorschlag
 * entstehen per Klick ein LinkedIn-Post oder Blogpost (als ENTWURF).
 */
#[ORM\Entity(repositoryClass: MarketingTopicRepository::class)]
class MarketingTopic
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Bitte einen Titel angeben.')]
    public string $title = '';

    /** Worum es geht und welcher Nutzen kommuniziert wird */
    #[ORM\Column(type: Types::TEXT)]
    #[Assert\NotBlank(message: 'Bitte eine Beschreibung angeben.')]
    public string $description = '';

    /** Zielgruppe des Beitrags */
    #[ORM\Column(length: 255, nullable: true)]
    public ?string $audience = null;

    /** Keywords/Hashtags, kommasepariert */
    #[ORM\Column(length: 255, nullable: true)]
    public ?string $keywords = null;

    /** Empfehlung der KI, wann der Beitrag veröffentlicht werden sollte */
    #[ORM\Column(length: 100, nullable: true)]
    public ?string $timing = null;

    #[ORM\Column]
    public \DateTimeImmutable $createdAt;

    #[ORM\Column]
    public \DateTimeImmutable $updatedAt;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->updatedAt = new \DateTimeImmutable();
    }
}
