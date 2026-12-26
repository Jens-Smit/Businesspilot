<?php

namespace App\Tests\Unit;

use App\Service\Agent\TaskPlanner;
use PHPUnit\Framework\TestCase;

final class TaskPlannerTest extends TestCase
{
    private const AGENTS = ['moderator', 'analyst', 'mailer', 'support', 'marketer'];

    private TaskPlanner $planner;

    protected function setUp(): void
    {
        $this->planner = new TaskPlanner();
    }

    public function testValidPlanIsNormalized(): void
    {
        $plan = [
            'tasks' => [
                ['key' => 'audit', 'agent' => 'analyst', 'title' => 'Kennzahlen analysieren', 'instructions' => 'Analysiere die Kennzahlen.', 'depends_on' => []],
                ['key' => 'recommend', 'agent' => 'mailer', 'title' => 'Empfehlungen prüfen', 'instructions' => 'Erstelle Entwürfe.', 'depends_on' => ['audit']],
            ],
        ];

        $result = $this->planner->validate($plan, self::AGENTS);

        self::assertCount(2, $result);
        self::assertSame(['audit'], $result[1]['depends_on']);
    }

    public function testUnknownAgentIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->planner->validate([
            'tasks' => [
                ['key' => 'x', 'agent' => 'hacker', 'title' => 'T', 'instructions' => 'I', 'depends_on' => []],
            ],
        ], self::AGENTS);
    }

    public function testDuplicateKeysAreRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->planner->validate([
            'tasks' => [
                ['key' => 'a', 'agent' => 'analyst', 'title' => 'T', 'instructions' => 'I', 'depends_on' => []],
                ['key' => 'a', 'agent' => 'analyst', 'title' => 'T2', 'instructions' => 'I2', 'depends_on' => []],
            ],
        ], self::AGENTS);
    }

    public function testUnknownDependencyIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->planner->validate([
            'tasks' => [
                ['key' => 'a', 'agent' => 'analyst', 'title' => 'T', 'instructions' => 'I', 'depends_on' => ['missing']],
            ],
        ], self::AGENTS);
    }

    public function testCyclicDependenciesAreRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->planner->validate([
            'tasks' => [
                ['key' => 'a', 'agent' => 'analyst', 'title' => 'T', 'instructions' => 'I', 'depends_on' => ['b']],
                ['key' => 'b', 'agent' => 'analyst', 'title' => 'T2', 'instructions' => 'I2', 'depends_on' => ['a']],
            ],
        ], self::AGENTS);
    }

    public function testSelfDependencyIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->planner->validate([
            'tasks' => [
                ['key' => 'a', 'agent' => 'analyst', 'title' => 'T', 'instructions' => 'I', 'depends_on' => ['a']],
            ],
        ], self::AGENTS);
    }

    public function testEmptyPlanIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->planner->validate(['tasks' => []], self::AGENTS);
    }

    public function testTaskLimitIsEnforced(): void
    {
        $tasks = [];
        for ($i = 0; $i <= TaskPlanner::MAX_TASKS; ++$i) {
            $tasks[] = ['key' => 't'.$i, 'agent' => 'analyst', 'title' => 'T', 'instructions' => 'I', 'depends_on' => []];
        }

        $this->expectException(\InvalidArgumentException::class);
        $this->planner->validate(['tasks' => $tasks], self::AGENTS);
    }
}
