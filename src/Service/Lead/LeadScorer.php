<?php

namespace App\Service\Lead;

use App\Entity\Customer;
use App\Enum\LeadStatus;

/** Regelbasierte Lead-Bewertung (0-100). Gewichte bei Bedarf hier anpassen. */
final class LeadScorer
{
    public function score(Customer $c): int
    {
        if (\in_array($c->status, [LeadStatus::Lost, LeadStatus::Unqualified], true) || $c->optOut) {
            return 0;
        }

        $score = 0;

        $emp = $c->employeeCount ?? 0;
        $score += match (true) {
            $emp >= 250 => 25,
            $emp >= 50 => 20,
            $emp >= 10 => 12,
            $emp > 0 => 5,
            default => 0,
        };

        $seats = $c->seats ?? 0;
        $score += match (true) {
            $seats >= 100 => 15,
            $seats >= 20 => 10,
            $seats >= 5 => 5,
            default => 0,
        };

        // Mittlere Digitalisierung = Bedarf UND Reife für SaaS
        $dig = $c->digitalizationRate;
        if (null !== $dig) {
            $score += match (true) {
                $dig >= 20 && $dig <= 60 => 20,
                $dig > 60 => 12,
                default => 8,
            };
        }

        $score += $c->contactEmail ? 10 : 0;
        $score += $c->contactName ? 5 : 0;
        $score += $c->website ? 5 : 0;
        $score += ($c->description && mb_strlen($c->description) > 40) ? 5 : 0;

        $score += match ($c->status) {
            LeadStatus::Replied => 10,
            LeadStatus::Interested => 25,
            LeadStatus::Demo => 30,
            LeadStatus::Won => 35,
            default => 0,
        };

        return max(0, min(100, $score));
    }

    public function apply(Customer $c): void
    {
        $c->leadScore = $this->score($c);
    }
}
