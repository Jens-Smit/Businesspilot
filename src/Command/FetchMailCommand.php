<?php

namespace App\Command;

use App\Service\Mail\MailSync;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Scheduler\Attribute\AsPeriodicTask;

#[AsCommand(name: 'app:mail:fetch', description: 'Ruft neue E-Mails per IMAP ab, klassifiziert Antworten und bereitet Antwort-Entwürfe vor.')]
#[AsPeriodicTask(frequency: '10 minutes')]
final class FetchMailCommand extends Command
{
    public function __construct(private readonly MailSync $sync)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        if (!$this->sync->isConfigured()) {
            $io->note('IMAP ist nicht konfiguriert – übersprungen.');

            return Command::SUCCESS;
        }

        try {
            $r = $this->sync->run();
        } catch (\Throwable $e) {
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        $io->success(\sprintf('%d neue Mails, %d davon Kunden zugeordnet.', $r['new'], $r['matched']));

        return Command::SUCCESS;
    }
}
