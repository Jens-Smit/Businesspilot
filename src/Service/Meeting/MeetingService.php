<?php

namespace App\Service\Meeting;

use App\Entity\AgentEvent;
use App\Entity\Meeting;
use App\Entity\MeetingMessage;
use App\Entity\MeetingParticipant;
use App\Enum\MeetingMessageType;
use App\Enum\MeetingParticipantType;
use App\Enum\MeetingStatus;
use App\Repository\AgentEventRepository;
use App\Repository\MeetingParticipantRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

/**
 * Zentrale Anwendungslogik fuer Meetings: Statuswechsel laufen ausschliesslich
 * hier, nie direkt aus Controllern. Nachrichten und Events werden vor
 * jeder Veroeffentlichung persistent gespeichert.
 */
final class MeetingService implements MeetingMessagesInterface
{
    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly AgentEventRepository $events,
        private readonly MeetingParticipantRepository $participants,
    ) {
    }

    /**
     * @param array<string, mixed> $settings
     */
    public function create(\App\Entity\User $user, string $title, string $goal, array $settings = []): Meeting
    {
        $meeting = new \App\Entity\Meeting();
        $meeting->createdBy = $user;
        $meeting->title = $title;
        $meeting->goal = $goal;
        $meeting->settings = $settings;

        $this->em->persist($meeting);

        // Ersteller als Teilnehmer + Moderator-Agent als permanenter Teilnehmer
        $this->addParticipant($meeting, 'user:'.$user->id, MeetingParticipantType::User, $user->email, 'owner');
        $this->addParticipant($meeting, 'moderator', MeetingParticipantType::Agent, 'Moderator', 'moderator');

        $this->em->flush();
        $this->record($meeting, 'meeting.created', ['title' => $title]);

        return $meeting;
    }

    public function start(Meeting $meeting): Meeting
    {
        $this->transition($meeting, MeetingStatus::Planning);
        $meeting->startedAt = new \DateTimeImmutable();
        $this->em->flush();
        $this->transition($meeting, MeetingStatus::Running);
        $this->record($meeting, 'meeting.started', []);

        return $meeting;
    }

    public function pause(Meeting $meeting): Meeting
    {
        $this->transition($meeting, MeetingStatus::Paused);
        $this->em->flush();
        $this->record($meeting, 'meeting.paused', []);

        return $meeting;
    }

    public function resume(Meeting $meeting): Meeting
    {
        $this->transition($meeting, MeetingStatus::Running);
        $this->em->flush();
        $this->record($meeting, 'meeting.resumed', []);

        return $meeting;
    }

    public function cancel(Meeting $meeting): Meeting
    {
        $this->transition($meeting, MeetingStatus::Cancelled);
        $this->em->flush();
        $this->record($meeting, 'meeting.cancelled', []);

        return $meeting;
    }

    public function complete(Meeting $meeting): Meeting
    {
        $this->transition($meeting, MeetingStatus::Completed);
        $meeting->completedAt = new \DateTimeImmutable();
        $this->em->flush();
        $this->record($meeting, 'meeting.completed', []);

        return $meeting;
    }

    public function postUserMessage(Meeting $meeting, \App\Entity\User $user, string $content): MeetingMessage
    {
        $message = new MeetingMessage();
        $message->meeting = $meeting;
        $message->participant = $this->findParticipant($meeting, 'user:'.$user->id);
        $message->messageType = MeetingMessageType::User;
        $message->content = $content;

        $this->em->persist($message);
        $this->em->flush();
        $this->record($meeting, 'message.created', ['messageId' => $message->id, 'type' => 'user']);

        return $message;
    }

    public function postAgentMessage(Meeting $meeting, string $agentKey, string $content, ?MeetingMessage $replyTo = null): MeetingMessage
    {
        $message = new MeetingMessage();
        $message->meeting = $meeting;
        $message->participant = $this->findParticipant($meeting, $agentKey);
        $message->messageType = MeetingMessageType::Agent;
        $message->content = $content;
        $message->replyTo = $replyTo;

        $this->em->persist($message);
        $this->em->flush();
        $this->record($meeting, 'message.created', ['messageId' => $message->id, 'type' => 'agent', 'agent' => $agentKey]);

        return $message;
    }

    public function postSystemMessage(Meeting $meeting, string $content): MeetingMessage
    {
        $message = new MeetingMessage();
        $message->meeting = $meeting;
        $message->messageType = MeetingMessageType::System;
        $message->content = $content;

        $this->em->persist($message);
        $this->em->flush();
        $this->record($meeting, 'message.created', ['messageId' => $message->id, 'type' => 'system']);

        return $message;
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function record(Meeting $meeting, string $eventType, array $payload): AgentEvent
    {
        $event = new AgentEvent();
        $event->meeting = $meeting;
        $event->sequence = $this->events->nextSequence((int) $meeting->id);
        $event->eventType = $eventType;
        $event->payload = $payload;

        $this->em->persist($event);
        $this->em->flush();

        return $event;
    }

    public function transition(Meeting $meeting, MeetingStatus $target): void
    {
        $current = $meeting->status;
        if (!$current->canTransitionTo($target)) {
            throw new ConflictHttpException(sprintf('Ungültiger Statuswechsel für Meeting #%d: %s -> %s.', $meeting->id, $current->value, $target->value));
        }

        $meeting->status = $target;
    }

    public function addParticipant(Meeting $meeting, string $key, MeetingParticipantType $type, string $displayName, string $role): MeetingParticipant
    {
        $participant = new MeetingParticipant();
        $participant->meeting = $meeting;
        $participant->participantKey = $key;
        $participant->participantType = $type;
        $participant->displayName = $displayName;
        $participant->role = $role;

        $this->em->persist($participant);

        return $participant;
    }

    private function findParticipant(Meeting $meeting, string $key): ?MeetingParticipant
    {
        return $this->participants->findOneBy(['meeting' => $meeting, 'participantKey' => $key]);
    }
}
