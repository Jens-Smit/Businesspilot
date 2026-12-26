<?php

namespace App\Service\Agent;

use App\Entity\AgentProfile;
use App\Entity\AgentProfileVersion;
use App\Repository\AgentProfileRepository;
use Doctrine\ORM\EntityManagerInterface;

/**
 * Registry der verfuegbaren Agenten.
 *
 * Zentrale Sicherheitsregel: Ein Profilschluessel wird ausschliesslich gegen
 * diese feste Allowlist bestehender Symfony-AI-Agent-Services aufgeloest.
 * Aus Datenbankeintraegen wird NIEMALS Code, Klassen oder Services geladen.
 */
final class AgentRegistry
{
    /** @var array<string, string> agentKey => Service-ID des fix konfigurierten Symfony-AI-Agents */
    private const ALLOWED_AGENT_SERVICES = [
        'moderator' => 'ai.agent.moderator',
        'mailer' => 'ai.agent.mailer',
        'analyst' => 'ai.agent.analyst',
        'support' => 'ai.agent.support',
        'marketer' => 'ai.agent.marketer',
        'critic' => 'ai.agent.analyst',
    ];

    private const DEFAULT_PROFILES = [
        'moderator' => ['Moderator', 'Gespraechsleitung: Ziel verstehen, Agenda erstellen, Ergebnisse zusammenfassen'],
        'mailer' => ['Vertrieb', 'Akquise-, Nachfass- und Antwortentwuerfe mit Produktwissen'],
        'analyst' => ['Analyst', 'Analyse und Bewertung von Kennzahlen und Antworten'],
        'support' => ['Support', 'Kundenanfragen auf Basis der Support-Wissensbasis'],
        'marketer' => ['Marketing', 'LinkedIn- und Blog-Beitraege aus dem Beitragsplan'],
        'critic' => ['Critic', 'Qualitaetspruefung: Fakten, Widersprueche, Vollstaendigkeit und Risiken der Ergebnisse'],
    ];

    private bool $seeded = false;

    public function __construct(
        private readonly AgentProfileRepository $profiles,
        private readonly EntityManagerInterface $em,
    ) {
    }

    /** @return list<string> */
    public function allowedAgentKeys(): array
    {
        return array_keys(self::ALLOWED_AGENT_SERVICES);
    }

    public function isAllowed(string $agentKey): bool
    {
        return isset(self::ALLOWED_AGENT_SERVICES[$agentKey]);
    }

    public function agentServiceId(string $agentKey): ?string
    {
        return self::ALLOWED_AGENT_SERVICES[$agentKey] ?? null;
    }

    public function getProfile(string $agentKey): ?AgentProfile
    {
        $this->ensureDefaults();
        $profile = $this->profiles->findOneBy(['agentKey' => $agentKey]);

        return ($profile instanceof AgentProfile && $profile->enabled) ? $profile : null;
    }

    /**
     * Legt die System-Profile der fuenf bestehenden Agenten an, falls fehlend
     * (Migration der YAML-Konfiguration in die Registry, ohne doppelte Logik).
     */
    public function ensureDefaults(): void
    {
        if ($this->seeded) {
            return;
        }

        foreach (self::DEFAULT_PROFILES as $key => [$name, $description]) {
            $profile = $this->profiles->findOneBy(['agentKey' => $key]);
            if ($profile instanceof AgentProfile) {
                continue;
            }

            $profile = new AgentProfile();
            $profile->agentKey = $key;
            $profile->name = $name;
            $profile->description = $description;

            $version = new AgentProfileVersion();
            $version->profile = $profile;
            $version->version = 1;
            $version->provider = 'mistral';
            $version->model = 'mistral-small-latest';
            $version->status = AgentProfileVersion::STATUS_ACTIVE;
            $version->approvedAt = new \DateTimeImmutable();
            $profile->activeVersion = $version;

            $this->em->persist($profile);
        }

        $this->em->flush();
        $this->seeded = true;
    }
}
