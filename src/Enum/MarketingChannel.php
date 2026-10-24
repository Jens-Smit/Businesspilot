<?php

namespace App\Enum;

enum MarketingChannel: string
{
    case Linkedin = 'linkedin';
    case Blog = 'blog';

    public function label(): string
    {
        return match ($this) {
            self::Linkedin => 'LinkedIn',
            self::Blog => 'Blog',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Linkedin => 'bg-blue-100 text-blue-700',
            self::Blog => 'bg-emerald-100 text-emerald-700',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Linkedin => '💼',
            self::Blog => '📝',
        };
    }
}
