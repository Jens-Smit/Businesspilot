<?php

namespace App\Command;

use App\Service\Ai\InsightService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Scheduler\Attribute\AsCronTask;

#[AsCommand(name: 'app:ai:optimize', description: 'Wertet Kampagnendaten aus und erzeugt KI-Erkenntnisse + Vorlagenvorschlag.')]
#[AsCronTask(expression: '30 5 * * *', timezone: 'Europe/Berlin')]
final class OptimizeCommand extends Command
{
    public function __construct(private readonly InsightService $insights)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        try {
            $insight = $this->insights->run();
        } catch (\Throwable $e) {
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        $insight ? $io->success('Neue Auswertung erstellt.') : $io->note('Noch zu wenige gesendete Mails (min. 10) für eine Auswertung.');

        return Command::SUCCESS;
    }
}
