<?php

namespace App\Enum;

/**
 * Status einer Sprachsitzung im Meeting.
 */
enum VoiceSessionStatus: string
{
    case Recorded = 'recorded';
    case Processing = 'processing';
    case Transcribed = 'transcribed';
    case Failed = 'failed';
    case Discarded = 'discarded';
}
