<?php

namespace App\Service\Agent;

/**
 * Schnittstelle der Agenten-Ausfuehrung.
 * Die Produktions-Implementierung loest $agentKey gegen eine feste Allowlist
 * bestehender Symfony-AI-Agent-Services auf (AgentRuntime).
 */
interface AgentRuntimeInterface
{
    /**
     * @throws \RuntimeException wenn der Agent keine verwertbare Antwort liefert
     * @throws \InvalidArgumentException wenn der Agent-Key nicht erlaubt ist
     */
    public function execute(string $agentKey, string $system, string $user): string;
}
