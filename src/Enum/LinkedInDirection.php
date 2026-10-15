<?php

namespace App\Enum;

enum LinkedInDirection: string
{
    case Inbound = 'inbound';
    case Outbound = 'outbound';

    public function label(): string
    {
        return match ($this) {
            self::Inbound => 'Empfangen',
            self::Outbound => 'Gesendet',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Inbound => 'bg-blue-100 text-blue-700',
            self::Outbound => 'bg-green-100 text-green-700',
        };
    }
}
