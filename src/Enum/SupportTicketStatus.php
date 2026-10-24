<?php

namespace App\Enum;

enum SupportTicketStatus: string
{
    case New = 'new';
    case AwaitingApproval = 'awaiting_approval';
    case WaitingForUser = 'waiting_for_user';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Neu',
            self::AwaitingApproval => 'Freigabe erforderlich',
            self::WaitingForUser => 'Wartet auf Kunde',
            self::Resolved => 'Gelöst',
            self::Closed => 'Geschlossen',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::New => 'bg-blue-100 text-blue-700',
            self::AwaitingApproval => 'bg-amber-100 text-amber-800',
            self::WaitingForUser => 'bg-slate-100 text-slate-600',
            self::Resolved => 'bg-green-100 text-green-700',
            self::Closed => 'bg-slate-100 text-slate-500',
        };
    }
}
