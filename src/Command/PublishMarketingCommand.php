<?php

namespace App\Command;

use App\Enum\MarketingPostStatus;
use App\Repository\MarketingPostRepository;
use App\Service\Marketing\MarketingPublisher;
use Doctrine\ORM\EntityManagerInterface;
use Psr\Log\LoggerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Scheduler\Attribute\AsPeriodicTask;

#[AsCommand(name: 'app:marketing:publish', description: 'Veroeffentlicht freigegebene Marketing-Beitraege, deren Ausfuehrungsdatum erreicht ist (Blog per API auf jenssmit.de, LinkedIn per REST-API).')]
#[AsPeriodicTask(frequency: '15 minutes')]
final class PublishMarketingCommand extends Command
{
    public function __construct(
        private readonly MarketingPostRepository $posts,
        private readonly MarketingPublisher $publisher,
        private readonly EntityManagerInterface $em,
        private readonly LoggerInterface $logger,
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $due = $this->posts->findDue(new \DateTimeImmutable());
        if ([] === $due) {
            return Command::SUCCESS;
        }

        $ok = 0;
        $failed = 0;
        foreach ($due as $post) {
            try {
                $post->publishedUrl = $this->publisher->publish($post);
                $post->status = MarketingPostStatus::Published;
                $post->publishedAt = new \DateTimeImmutable();
                $post->errorMessage = null;
                ++$ok;
            } catch (\Throwable $e) {
                $post->status = MarketingPostStatus::Failed;
                $post->errorMessage = mb_substr($e->getMessage(), 0, 1000);
                ++$failed;
                $this->logger->error('Marketing-Publish fehlgeschlagen: '.$e->getMessage());
            }
            $post->updatedAt = new \DateTimeImmutable();
        }

        $this->em->flush();
        $io->success(sprintf('%d Beitraege veroeffentlicht, %d fehlgeschlagen.', $ok, $failed));

        return $failed > 0 ? Command::FAILURE : Command::SUCCESS;
    }
}
