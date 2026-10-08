<?php

namespace App\Enum;

enum LeadStatus: string
{
    case New = 'new';
    case Contacted = 'contacted';
    case Replied = 'replied';
    case Interested = 'interested';
    case Demo = 'demo';
    case Won = 'won';
    case Lost = 'lost';
    case Unqualified = 'unqualified';

    public function label(): string
    {
        return match ($this) {
            self::New => 'Neu',
            self::Contacted => 'Kontaktiert',
            self::Replied => 'Geantwortet',
            self::Interested => 'Interessiert',
            self::Demo => 'Demo vereinbart',
            self::Won => 'Gewonnen',
            self::Lost => 'Verloren',
            self::Unqualified => 'Nicht qualifiziert',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::New => 'bg-slate-100 text-slate-700',
            self::Contacted => 'bg-blue-100 text-blue-700',
            self::Replied => 'bg-cyan-100 text-cyan-700',
            self::Interested => 'bg-amber-100 text-amber-800',
            self::Demo => 'bg-purple-100 text-purple-700',
            self::Won => 'bg-green-100 text-green-700',
            self::Lost => 'bg-red-100 text-red-700',
            self::Unqualified => 'bg-zinc-200 text-zinc-600',
        };
    }

    public function bar(): string
    {
        return match ($this) {
            self::New => 'bg-slate-400',
            self::Contacted => 'bg-blue-500',
            self::Replied => 'bg-cyan-500',
            self::Interested => 'bg-amber-500',
            self::Demo => 'bg-purple-500',
            self::Won => 'bg-green-500',
            self::Lost => 'bg-red-400',
            self::Unqualified => 'bg-zinc-400',
        };
    }

    /** Fortschrittsrang; negative Stati = -1 */
    public function rank(): int
    {
        return match ($this) {
            self::New => 0,
            self::Contacted => 1,
            self::Replied => 2,
            self::Interested => 3,
            self::Demo => 4,
            self::Won => 5,
            self::Lost, self::Unqualified => -1,
        };
    }

    public static function fromLabelOrValue(string $input): ?self
    {
        $needle = mb_strtolower(trim($input));
        if ('' === $needle) {
            return null;
        }
        foreach (self::cases() as $case) {
            if ($needle === $case->value || $needle === mb_strtolower($case->label())) {
                return $case;
            }
        }

        return null;
    }
}
