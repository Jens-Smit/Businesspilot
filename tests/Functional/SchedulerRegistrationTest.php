<?php

namespace App\Tests\Functional;

use App\Schedule;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\Scheduler\RecurringMessage;
use Symfony\Component\Scheduler\ScheduleProviderInterface;

/**
 * Belegt, welche wiederkehrenden Aufgaben der Scheduler registriert.
 *
 * Die Tasks werden über #[AsPeriodicTask]/#[AsCronTask]-Attribute auf den
 * Console-Commands deklariert (src/Schedule.php bleibt bewusst leer).
 * Dieser Test verhindert, dass registrierte Tasks unbemerkt verloren gehen.
 */
final class SchedulerRegistrationTest extends KernelTestCase
{
    private const EXPECTED_TASKS = [
        'app:mail:fetch',
        'app:support:mail:fetch',
        'app:ai:optimize',
        'app:marketing:publish',
        'app:support:sync-knowledge',
    ];

    public function testRegisteredRecurringTasks(): void
    {
        foreach (self::EXPECTED_TASKS as $command) {
            self::assertContains($command, $this->registeredTaskIds(), sprintf('Scheduler-Task für %s ist nicht registriert.', $command));
        }
    }

    public function testDailyPrepareIsNotScheduled(): void
    {
        // Tägliche Entwurfs-Neuerzeugung passiert bewusst nur manuell (Dashboard/CLI).
        self::assertNotContains('app:daily-prepare', $this->registeredTaskIds());
    }

    /**
     * @return list<string>
     */
    private function registeredTaskIds(): array
    {
        self::bootKernel();
        $provider = self::getContainer()->get(Schedule::class);
        self::assertInstanceOf(ScheduleProviderInterface::class, $provider);

        $ids = [];
        foreach ($provider->getSchedule()->getRecurringMessages() as $task) {
            self::assertInstanceOf(RecurringMessage::class, $task);
            // Provider-Beschreibung: "Symfony\Component\Console\Messenger\RunCommandMessage (app:mail:fetch)"
            $description = $task->getProvider() instanceof \Stringable ? (string) $task->getProvider() : '';
            if (\preg_match('/\((app:[^)]+)\)/', $description, $m)) {
                $ids[] = $m[1];
            } else {
                $ids[] = $task->getProvider()->getId();
            }
        }

        return $ids;
    }
}
