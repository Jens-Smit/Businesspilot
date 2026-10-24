<?php

namespace App\\Entity;

use App\\Repository\\UserRepository;
use Doctrine\\ORM\\Mapping\\ORM;
use Symfony\\Bridge\\Doctrine\\Validator\\Constraints\\UniqueEntity;
use Symfony\\Component\\Security\\Core\\User\\PasswordAuthenticatedUserInterface;
use Symfony\\Component\\Security\\Core\\User\\UserInterface;
use Symfony\\Component\\Validator\\Constraints as Assert;

/**
 * Benutzerkonto fuer den Zugriff auf den Businesspilot.
 * Die Anwendung laeuft ausschliesslich im lokalen Netzwerk, der Zugang ist
 * trotzdem grundsaetzlich geschuetzt: Jede Route erfordert eine Anmeldung.
 */
#[ORM\\Entity(repositoryClass: UserRepository::class)]
#[UniqueEntity(fields: ['email'], errorPath: 'email', message: 'Diese E-Mail-Adresse ist bereits registriert.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    #[ORM\\Id]
    #[ORM\\GeneratedValue]
    #[ORM\\Column]
    public ?int $id = null;

    #[ORM\\Column(length: 180, unique: true)]
    #[Assert\\NotBlank(message: 'Bitte eine E-Mail-Adresse angeben.')]
    #[Assert\\Email(message: 'Ungueltige E-Mail-Adresse.')]
    public string $email = '';

    #[ORM\\Column(length: 100)]
    #[Assert\\NotBlank(message: 'Bitte einen Namen angeben.')]
    public string $name = '';

    /** @var list<string> */
    #[ORM\\Column]
    public array $roles = [];

    /** Gehashtes Passwort, Klartext wird nie gespeichert */
    #[ORM\\Column]
    public string $password = '';

    #[ORM\\Column]
    public \\DateTimeImmutable $createdAt;

    public function __construct()
    {
        $this->createdAt = new \\DateTimeImmutable();
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    /** @return list<string> */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = 'ROLE_USER';

        return array_values(array_unique($roles));
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function eraseCredentials(): void
    {
        // Das Objekt haelt keine Klartext-Zugangsdaten, daher gibt es nichts zu entfernen.
    }
}
