<?php

namespace App\Service\Meeting;

use App\Entity\AgentEvent;
use App\Entity\Meeting;
use App\Entity\MeetingMessage;

/**
 * Schmale Schnittstelle fuer Services, die Meeting-Beitraege und -Events
 * nur veroeffentlichen (Testbarkeit ohne finale MeetingService-Instanz).
 */
interface MeetingMessagesInterface
{
    public function postAgentMessage(Meeting $meeting, string $agentKey, string $content, ?MeetingMessage $replyTo = null): MeetingMessage;

    public function postSystemMessage(Meeting $meeting, string $content): MeetingMessage;

    /**
     * @param array<string, mixed> $payload
     */
    public function record(Meeting $meeting, string $eventType, array $payload): AgentEvent;
}
