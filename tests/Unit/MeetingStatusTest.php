<?php

namespace App\Tests\Unit;

use App\Enum\MeetingStatus;
use PHPUnit\Framework\TestCase;

final class MeetingStatusTest extends TestCase
{
    public function testCreatedCanStartPlanRunOrCancel(): void
    {
        $created = MeetingStatus::Created;

        self::assertTrue($created->canTransitionTo(MeetingStatus::Planning));
        self::assertTrue($created->canTransitionTo(MeetingStatus::Running));
        self::assertTrue($created->canTransitionTo(MeetingStatus::Cancelled));
        self::assertFalse($created->canTransitionTo(MeetingStatus::Completed));
        self::assertFalse($created->canTransitionTo(MeetingStatus::Paused));
    }

    public function testRunningCanPauseCompleteOrCancel(): void
    {
        $running = MeetingStatus::Running;

        self::assertTrue($running->canTransitionTo(MeetingStatus::Paused));
        self::assertTrue($running->canTransitionTo(MeetingStatus::Completed));
        self::assertTrue($running->canTransitionTo(MeetingStatus::WaitingForUser));
        self::assertFalse($running->canTransitionTo(MeetingStatus::Planning));
    }

    public function testPausedCanResume(): void
    {
        self::assertTrue(MeetingStatus::Paused->canTransitionTo(MeetingStatus::Running));
        self::assertTrue(MeetingStatus::Paused->canTransitionTo(MeetingStatus::Cancelled));
        self::assertFalse(MeetingStatus::Paused->canTransitionTo(MeetingStatus::Completed));
    }

    public function testFinalStatesAreClosed(): void
    {
        foreach ([MeetingStatus::Completed, MeetingStatus::Cancelled, MeetingStatus::Failed] as $final) {
            self::assertTrue($final->isFinal());
            self::assertSame([], $final->allowedTransitions());
        }
    }
}
