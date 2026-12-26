<?php

namespace App\Service\Agent;

use App\Entity\Meeting;
use Symfony\AI\Agent\AgentInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * Fuehrt einen Agent-Task mit dem zur Allowlist gehoerigen Symfony-AI-Agent aus.
 * Modell, Tools und Berechtigungen bleiben in der fixen Service-Konfiguration
 * definiert (config/packages/ai.yaml) - Datenbankeintraege steuern nur die Auswahl.
 */
final class AgentRuntime implements AgentRuntimeInterface
{
    /** @var array<string, AgentInterface> */
    private array $agents = [];

    public function __construct(
        private readonly AgentRegistry $registry,
        #[Autowire(service: 'ai.agent.moderator')]
        private readonly AgentInterface $moderator,
        #[Autowire(service: 'ai.agent.mailer')]
        private readonly AgentInterface $mailer,
        #[Autowire(service: 'ai.agent.analyst')]
        private readonly AgentInterface $analyst,
        #[Autowire(service: 'ai.agent.support')]
        private readonly AgentInterface $support,
        #[Autowire(service: 'ai.agent.marketer')]
        private readonly AgentInterface $marketer,
    ) {
    }


    /**
     * Fuehrt die Aufgabe eines Agenten aus. $agentKey wird gegen die Allowlist
     * geprueft; unbekannte Keys fuehren zu einem Fehler, nie zu beliebigem Code.
     */
    public function execute(string $agentKey, string $system, string $user): string
    {
        $agent = $this->resolve($agentKey);
        $content = $agent->call(
            new \Symfony\AI\Platform\Message\MessageBag(
                \Symfony\AI\Platform\Message\Message::forSystem($system),
                \Symfony\AI\Platform\Message\Message::ofUser($user),
            ),
            ['temperature' => 0.4],
        )->getContent();

        if (!\is_string($content) || '' === trim($content)) {
            throw new \RuntimeException('Der Agent hat keine verwertbare Antwort geliefert.');
        }

        return trim($content);
    }

    public function modelOf(string $agentKey): string
    {
        $this->registry->ensureDefaults();
        $profile = $this->registry->getProfile($agentKey);

        return $profile->activeVersion->model;
    }

    private function resolve(string $agentKey): AgentInterface
    {
        if (isset($this->agents[$agentKey])) {
            return $this->agents[$agentKey];
        }

        if (!$this->registry->isAllowed($agentKey)) {
            throw new \InvalidArgumentException(sprintf('Agent "%s" ist nicht in der Allowlist der Runtime.', $agentKey));
        }

        return $this->agents[$agentKey] = match ($this->registry->agentServiceId($agentKey)) {
            'ai.agent.moderator' => $this->moderator,
            'ai.agent.mailer' => $this->mailer,
            'ai.agent.analyst' => $this->analyst,
            'ai.agent.support' => $this->support,
            'ai.agent.marketer' => $this->marketer,
            'ai.agent.analyst' => $this->analyst,
            default => throw new \InvalidArgumentException(sprintf('Kein Runtime-Agent fuer "%s" konfiguriert.', $agentKey)),
        };
    }
}
