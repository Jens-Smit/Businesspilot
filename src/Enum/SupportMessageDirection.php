<?php

namespace App\Enum;

enum SupportMessageDirection: string
{
    case Inbound = 'inbound';
    case Outbound = 'outbound';

    public function label(): string
    {
        return match ($this) {
            self::Inbound => 'Eingehend',
            self::Outbound => 'Ausgehend',
        };
    }
}
