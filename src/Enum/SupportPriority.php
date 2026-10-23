<?php

namespace App\Enum;

enum SupportPriority: string
{
    case Low = 'low';
    case Normal = 'normal';
    case High = 'high';
    case Urgent = 'urgent';

    public function label(): string
    {
        return match ($this) {
            self::Low => 'Niedrig',
            self::Normal => 'Normal',
            self::High => 'Hoch',
            self::Urgent => 'Dringend',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Low => 'bg-slate-100 text-slate-600',
            self::Normal => 'bg-blue-100 text-blue-700',
            self::High => 'bg-amber-100 text-amber-800',
            self::Urgent => 'bg-red-100 text-red-700',
        };
    }
}
