<?php

namespace App\Command;

use App\Service\Support\SupportMailSync;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Scheduler\Attribute\AsPeriodicTask;

#[AsCommand(name: 'app:support:mail:fetch', description: 'Ruft das Support-Postfach per IMAP ab, erstellt Tickets und bereitet KI-Antwort- und Issue-Entwürfe zur Freigabe vor.')]
#[AsPeriodicTask(frequency: '10 minutes')]
final class FetchSupportMailCommand extends Command
{
    public function __construct(private readonly SupportMailSync $sync)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        if (!$this->sync->isConfigured()) {
            $io->note('Support-Postfach ist nicht konfiguriert – übersprungen.');

            return Command::SUCCESS;
        }

        try {
            $r = $this->sync->run();
        } catch (\Throwable $e) {
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        $io->success(\sprintf('%d neue Support-Mails in %d Tickets. Entwürfe liegen im Support-Dashboard zur Freigabe bereit.', $r['new'], $r['triaged']));

        return Command::SUCCESS;
    }
}
