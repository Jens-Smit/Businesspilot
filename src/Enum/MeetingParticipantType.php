<?php

namespace App\Enum;

/**
 * Art eines Meeting-Teilnehmers.
 */
enum MeetingParticipantType: string
{
    case User = 'user';
    case Agent = 'agent';
    case System = 'system';
}
