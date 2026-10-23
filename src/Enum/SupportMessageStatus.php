<?php

namespace App\Enum;

enum SupportMessageStatus: string
{
    case Received = 'received';
    case PendingApproval = 'pending_approval';
    case Sent = 'sent';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Received => 'Empfangen',
            self::PendingApproval => 'Freigabe erforderlich',
            self::Sent => 'Gesendet',
            self::Rejected => 'Abgelehnt',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Received => 'bg-blue-100 text-blue-700',
            self::PendingApproval => 'bg-amber-100 text-amber-800',
            self::Sent => 'bg-green-100 text-green-700',
            self::Rejected => 'bg-slate-100 text-slate-500',
        };
    }
}
