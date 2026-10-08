<?php

namespace App\Service\Mail;

use App\Service\Ai\ReplyProcessor;
use Psr\Log\LoggerInterface;

final class MailSync
{
    public function __construct(
        private readonly ImapMailboxReader $reader,
        private readonly ReplyProcessor $processor,
        private readonly LoggerInterface $logger,
    ) {
    }

    public function isConfigured(): bool
    {
        return $this->reader->isConfigured();
    }

    /** @return array{new:int, matched:int, errors:list<string>} */
    public function run(int $days = 14): array
    {
        $new = $this->reader->fetchNew($days);

        $matched = 0;
        $errors = [];
        foreach ($new as $mail) {
            if (!$mail->customer) {
                continue;
            }
            ++$matched;
            try {
                $this->processor->process($mail);
            } catch (\Throwable $e) {
                $this->logger->error('Verarbeitung eingehender Mail fehlgeschlagen: '.$e->getMessage());
                $errors[] = $e->getMessage();
            }
        }

        return ['new' => \count($new), 'matched' => $matched, 'errors' => $errors];
    }
}
