<?php

namespace App\Command;

use App\Service\Support\HelpKnowledgeSync;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Scheduler\Attribute\AsPeriodicTask;

#[AsCommand(name: 'app:support:sync-knowledge', description: 'Lädt die GastroOS-Hilfe (help-content.json aus dem GastroOS_help-Repository) in die Support-Wissensbasis.')]
#[AsPeriodicTask(frequency: '1 day')]
final class SyncSupportKnowledgeCommand extends Command
{
    public function __construct(private readonly HelpKnowledgeSync $sync)
    {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        try {
            $r = $this->sync->sync();
        } catch (\Throwable $e) {
            $io->error($e->getMessage());

            return Command::FAILURE;
        }

        $io->success(\sprintf('Wissensbasis synchronisiert: %d neu, %d aktualisiert, %d entfernt.', $r['created'], $r['updated'], $r['removed']));

        return Command::SUCCESS;
    }
}
