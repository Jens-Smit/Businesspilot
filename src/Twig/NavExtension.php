<?php

namespace App\Twig;

use App\Enum\MailType;
use App\Repository\EmailMessageRepository;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class NavExtension extends AbstractExtension
{
    public function __construct(private readonly EmailMessageRepository $mails)
    {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('unread_count', fn (): int => $this->mails->countUnread()),
            new TwigFunction('draft_count', fn (): int => $this->mails->countDrafts()),
        ];
    }
}
