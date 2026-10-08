<?php

namespace App\Enum;

enum MailStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Received = 'received';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Entwurf',
            self::Sent => 'Gesendet',
            self::Received => 'Empfangen',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Draft => 'bg-amber-100 text-amber-800',
            self::Sent => 'bg-green-100 text-green-700',
            self::Received => 'bg-blue-100 text-blue-700',
        };
    }
}
