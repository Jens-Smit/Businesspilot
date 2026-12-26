<?php

namespace App\Enum;

/**
 * Art einer Meeting-Nachricht.
 */
enum MeetingMessageType: string
{
    case User = 'user';
    case Agent = 'agent';
    case System = 'system';
    case Tool = 'tool';
}
