<?php

namespace App\Enum;

/**
 * Status eines Meetings bzw. Arbeitsauftrags.
 */
enum MeetingStatus: string
{
    case Created = 'created';
    case Planning = 'planning';
    case Running = 'running';
    case WaitingForUser = 'waiting_for_user';
    case Paused = 'paused';
    case Completed = 'completed';
    case Failed = 'failed';
    case Cancelled = 'cancelled';

    /**
     * @return list<self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Created => [self::Planning, self::Running, self::Cancelled],
            self::Planning => [self::Running, self::WaitingForUser, self::Cancelled, self::Failed],
            self::Running => [self::WaitingForUser, self::Paused, self::Completed, self::Cancelled, self::Failed],
            self::WaitingForUser => [self::Running, self::Paused, self::Completed, self::Cancelled],
            self::Paused => [self::Running, self::WaitingForUser, self::Cancelled],
            self::Completed, self::Cancelled, self::Failed => [],
        };
    }

    public function canTransitionTo(self $target): bool
    {
        return \in_array($target, $this->allowedTransitions(), true);
    }

    public function isFinal(): bool
    {
        return [] === $this->allowedTransitions();
    }
}
