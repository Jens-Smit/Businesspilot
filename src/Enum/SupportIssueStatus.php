<?php

namespace App\Enum;

enum SupportIssueStatus: string
{
    case PendingApproval = 'pending_approval';
    case Created = 'created';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::PendingApproval => 'Freigabe erforderlich',
            self::Created => 'Issue erstellt',
            self::Rejected => 'Abgelehnt',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::PendingApproval => 'bg-amber-100 text-amber-800',
            self::Created => 'bg-green-100 text-green-700',
            self::Rejected => 'bg-slate-100 text-slate-500',
        };
    }
}
