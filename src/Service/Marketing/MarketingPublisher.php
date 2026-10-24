<?php

namespace App\Service\Marketing;

use App\Entity\MarketingPost;
use App\Enum\MarketingChannel;

/**
 * Faedert die Veroeffentlichung eines freigegebenen Beitrags an den
 * passenden Publisher (Blog -> jenssmit.de-API, LinkedIn -> REST-API).
 * Wird vom Scheduler zum Ausfuehrungsdatum und vom Retry-Button genutzt.
 */
final class MarketingPublisher
{
    public function __construct(
        private readonly BlogPublisher $blog,
        private readonly LinkedInPublisher $linkedin,
    ) {
    }

    /**
     * @return string URL bzw. URN des veroeffentlichten Beitrags
     */
    public function publish(MarketingPost $post): string
    {
        return match ($post->channel) {
            MarketingChannel::Blog => $this->blog->publish($post)['url'],
            MarketingChannel::Linkedin => $this->linkedin->publish($post),
        };
    }
}
