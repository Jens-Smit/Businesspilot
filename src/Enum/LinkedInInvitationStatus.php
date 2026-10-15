<?php

namespace App\Enum;

enum LinkedInInvitationStatus: string
{
    case Pending = 'pending';
    case Accepted = 'accepted';
    case Ignored = 'ignored';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Offen',
            self::Accepted => 'Angenommen',
            self::Ignored => 'Ignoriert',
            self::Failed => 'Fehlgeschlagen',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Pending => 'bg-amber-100 text-amber-800',
            self::Accepted => 'bg-green-100 text-green-700',
            self::Ignored => 'bg-slate-100 text-slate-600',
            self::Failed => 'bg-red-100 text-red-700',
        };
    }
}
