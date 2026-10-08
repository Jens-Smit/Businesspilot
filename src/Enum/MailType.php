<?php

namespace App\Enum;

enum MailType: string
{
    case Acquisition = 'acquisition';
    case FollowUp = 'followup';
    case Reply = 'reply';
    case Manual = 'manual';

    public function label(): string
    {
        return match ($this) {
            self::Acquisition => 'Akquise',
            self::FollowUp => 'Nachfassen',
            self::Reply => 'Antwort',
            self::Manual => 'Manuell',
        };
    }
}
