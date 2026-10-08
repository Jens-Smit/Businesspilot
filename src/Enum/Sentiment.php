<?php

namespace App\Enum;

enum Sentiment: string
{
    case Interested = 'interested';
    case Question = 'question';
    case NotInterested = 'not_interested';
    case OutOfOffice = 'out_of_office';
    case Unsubscribe = 'unsubscribe';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Interested => 'Interesse',
            self::Question => 'Rückfrage',
            self::NotInterested => 'Kein Interesse',
            self::OutOfOffice => 'Abwesenheit',
            self::Unsubscribe => 'Abmeldung',
            self::Other => 'Sonstiges',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Interested => 'bg-green-100 text-green-700',
            self::Question => 'bg-cyan-100 text-cyan-700',
            self::NotInterested, self::Unsubscribe => 'bg-red-100 text-red-700',
            self::OutOfOffice => 'bg-zinc-200 text-zinc-600',
            self::Other => 'bg-slate-100 text-slate-700',
        };
    }

    /** Zählt als "echte" positive Resonanz für die Auswertung */
    public function isEngaged(): bool
    {
        return self::Interested === $this || self::Question === $this;
    }
}
