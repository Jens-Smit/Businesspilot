<?php

namespace App\Twig;

use App\Enum\MailType;
use App\Repository\EmailMessageRepository;
use App\Repository\MarketingPostRepository;
use App\Repository\SupportIssueDraftRepository;
use App\Repository\SupportMessageRepository;
use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

final class NavExtension extends AbstractExtension
{
    public function __construct(
        private readonly EmailMessageRepository $mails,
        private readonly SupportMessageRepository $supportReplies,
        private readonly SupportIssueDraftRepository $supportIssues,
        private readonly MarketingPostRepository $marketingPosts,
    ) {
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('unread_count', fn (): int => $this->mails->countUnread()),
            new TwigFunction('draft_count', fn (): int => $this->mails->countDrafts()),
            new TwigFunction('support_pending_count', fn (): int => $this->supportReplies->countPending() + $this->supportIssues->countPending()),
            new TwigFunction('marketing_pending_count', fn (): int => $this->marketingPosts->countDrafts()),
        ];
    }
}
