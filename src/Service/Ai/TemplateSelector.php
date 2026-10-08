<?php

namespace App\Service\Ai;

use App\Entity\EmailTemplate;
use App\Enum\MailType;
use App\Repository\EmailTemplateRepository;
use App\Service\Stats\CampaignStats;

/**
 * Wählt die Vorlage für den nächsten Entwurf:
 * 1. Jede aktive Vorlage bekommt zunächst mindestens MIN_SAMPLES Versendungen (Test-Phase).
 * 2. Danach in ~80 % der Fälle die Vorlage mit der besten Resonanzquote, sonst zufällig (Exploration).
 */
final class TemplateSelector
{
    private const MIN_SAMPLES = 10;
    private const EXPLORATION_PERCENT = 20;

    public function __construct(
        private readonly EmailTemplateRepository $templates,
        private readonly CampaignStats $stats,
    ) {
    }

    public function pick(MailType $type): ?EmailTemplate
    {
        $templates = $this->templates->findActive($type);
        if (!$templates) {
            return null;
        }
        if (1 === \count($templates)) {
            return $templates[0];
        }

        $stats = $this->stats->variantStats();
        $sent = static fn (EmailTemplate $t): int => $stats[$t->name]['sent'] ?? 0;

        $untested = array_filter($templates, static fn (EmailTemplate $t): bool => $sent($t) < self::MIN_SAMPLES);
        if ($untested) {
            usort($untested, static fn (EmailTemplate $a, EmailTemplate $b): int => $sent($a) <=> $sent($b));

            return $untested[0];
        }

        if (random_int(1, 100) <= self::EXPLORATION_PERCENT) {
            return $templates[array_rand($templates)];
        }

        usort($templates, static function (EmailTemplate $a, EmailTemplate $b) use ($stats): int {
            return [$stats[$b->name]['engagedRate'] ?? 0, $stats[$b->name]['replyRate'] ?? 0]
                <=> [$stats[$a->name]['engagedRate'] ?? 0, $stats[$a->name]['replyRate'] ?? 0];
        });

        return $templates[0];
    }
}
