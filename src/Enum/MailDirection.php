<?php

namespace App\Enum;

enum MailDirection: string
{
    case Inbound = 'inbound';
    case Outbound = 'outbound';
}
