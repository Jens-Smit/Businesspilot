<?php

namespace App\Service\Agent;

/**
 * Validiert einen Task-Plan (JSON aus dem Moderator) als strukturierten Vertrag.
 * Ungueltige Plaene landen NICHT in der Queue: unbekannte Agenten, doppelte Keys,
 * fehlende Abhaengigkeiten, Zyklen und Task-Limits werden hier abgelehnt.
 */
final class TaskPlanner
{
    public const MAX_TASKS = 8;

    /**
     * @param array<string, mixed> $plan roher Plan (z. B. JSON-Dekodiert)
     *
     * @return list<array{key: string, agent: string, title: string, instructions: string, depends_on: list<string>}>
     */
    public function validate(array $plan, array $allowedAgents): array
    {
        $rawTasks = $plan['tasks'] ?? null;
        if (!\is_array($rawTasks) || [] === $rawTasks) {
            throw new \InvalidArgumentException('Der Plan enthält keine Aufgaben.');
        }
        if (\count($rawTasks) > self::MAX_TASKS) {
            throw new \InvalidArgumentException(sprintf('Der Plan überschreitet das Limit von %d Aufgaben.', self::MAX_TASKS));
        }

        $tasks = [];
        $keys = [];
        foreach ($rawTasks as $raw) {
            if (!\is_array($raw)) {
                throw new \InvalidArgumentException('Ungültige Aufgaben-Definition im Plan.');
            }

            $key = trim((string) ($raw['key'] ?? ''));
            $agent = trim((string) ($raw['agent'] ?? ''));
            $title = trim((string) ($raw['title'] ?? ''));
            $instructions = trim((string) ($raw['instructions'] ?? $raw['description'] ?? ''));

            if ('' === $key || '' === $title || '' === $instructions) {
                throw new \InvalidArgumentException('Aufgaben brauchen key, title und instructions.');
            }
            if (isset($keys[$key])) {
                throw new \InvalidArgumentException(sprintf('Aufgaben-Schlüssel "%s" ist doppelt.', $key));
            }
            if (!\in_array($agent, $allowedAgents, true)) {
                throw new \InvalidArgumentException(sprintf('Agent "%s" ist im Meeting nicht verfügbar.', $agent));
            }

            $dependsOn = [];
            foreach ((array) ($raw['depends_on'] ?? []) as $dep) {
                $dep = trim((string) $dep);
                if ('' === $dep) {
                    continue;
                }
                $dependsOn[$dep] = true;
            }

            $keys[$key] = true;
            $tasks[] = ['key' => $key, 'agent' => $agent, 'title' => $title, 'instructions' => $instructions, 'depends_on' => array_keys($dependsOn)];
        }

        $this->assertDependenciesExist($tasks);
        $this->assertNoCycles($tasks);

        return $tasks;
    }

    /**
     * @param list<array{key: string, agent: string, title: string, instructions: string, depends_on: list<string>}> $tasks
     */
    private function assertDependenciesExist(array $tasks): void
    {
        $known = array_column($tasks, 'key');
        foreach ($tasks as $task) {
            foreach ($task['depends_on'] as $dep) {
                if (!\in_array($dep, $known, true)) {
                    throw new \InvalidArgumentException(sprintf('Abhängigkeit "%s" existiert nicht im Plan.', $dep));
                }
            }
        }
    }

    /**
     * @param list<array{key: string, agent: string, title: string, instructions: string, depends_on: list<string>}> $tasks
     */
    private function assertNoCycles(array $tasks): void
    {
        $graph = [];
        foreach ($tasks as $task) {
            $graph[$task['key']] = $task['depends_on'];
        }

        $visited = [];
        $stack = [];
        $visit = function (string $key) use (&$visit, &$graph, &$visited, &$stack): void {
            if (isset($stack[$key])) {
                throw new \InvalidArgumentException(sprintf('Zirkuläre Abhängigkeit über "%s" im Plan.', $key));
            }
            if (isset($visited[$key])) {
                return;
            }

            $stack[$key] = true;
            foreach ($graph[$key] as $dep) {
                $visit($dep);
            }
            unset($stack[$key]);
            $visited[$key] = true;
        };

        foreach (array_keys($graph) as $key) {
            $visit($key);
        }
    }
}
