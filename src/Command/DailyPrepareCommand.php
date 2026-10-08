<?php

namespace App\Command;

use App\Service\Workflow\DailyPreparation;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: 'app:daily-prepare', description: 'Bereitet Akquise- und Nachfass-Entwürfe vor (versendet NICHTS). Manueller Aufruf über Dashboard oder CLI – kein automatischer Cron mehr.')]
final class DailyPrepareCommand extends Command
{
    public function __construct(private readonly DailyPreparation $preparation)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addOption('limit', 'l', InputOption::VALUE_REQUIRED, 'Anzahl neuer Akquise-Entwürfe (Standard aus app.daily_new_limit)')
            ->addOption('force', 'f', InputOption::VALUE_NONE, 'Tageslimit ignorieren');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $limit = $input->getOption('limit');
        $r = $this->preparation->run(null !== $limit ? (int) $limit : null, (bool) $input->getOption('force'));

        $io->success(\sprintf('%d Akquise- und %d Nachfass-Entwürfe vorbereitet.', $r['acquisition'], $r['followups']));
        foreach ($r['errors'] as $err) {
            $io->warning($err);
        }

        return Command::SUCCESS;
    }
}
