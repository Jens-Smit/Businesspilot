<?php

namespace App\Enum;

enum MarketingPostStatus: string
{
    case Draft = 'draft';
    case Approved = 'approved';
    case Published = 'published';
    case Failed = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Entwurf (Vorschau)',
            self::Approved => 'Freigegeben (geplant)',
            self::Published => 'Veröffentlicht',
            self::Failed => 'Fehlgeschlagen',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Draft => 'bg-amber-100 text-amber-800',
            self::Approved => 'bg-indigo-100 text-indigo-700',
            self::Published => 'bg-green-100 text-green-700',
            self::Failed => 'bg-red-100 text-red-700',
        };
    }
}
