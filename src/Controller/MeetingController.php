<?php

namespace App\Controller;

use App\Entity\Meeting;
use App\Entity\AgentTask;
use App\Enum\AgentTaskStatus;
use App\Message\ModerateMeetingMessage;
use App\Message\PlanMeetingMessage;
use App\Repository\AgentTaskRepository;
use App\Repository\MeetingMessageRepository;
use App\Repository\MeetingParticipantRepository;
use App\Repository\MeetingRepository;
use App\Service\Meeting\MeetingService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Messenger\MessageBusInterface;
use App\Entity\VoiceSession;
use App\Enum\VoiceSessionStatus;
use App\Message\ProcessVoiceInputMessage;
use App\Repository\AgentEventRepository;
use App\Repository\VoiceSessionRepository;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

/**
 * Meeting-UI: Arbeitsauftraege anlegen, Verlauf lesen, Nachrichten senden,
 * Meeting steuern (Start, Pause, Fortsetzen, Abbruch).
 */
final class MeetingController extends AbstractController
{
    public function __construct(
        private readonly MeetingService $meetings,
        private readonly \Doctrine\ORM\EntityManagerInterface $em,
    ) {
    }

    #[Route('/meetings', name: 'app_meeting_index', methods: ['GET'])]
    public function index(MeetingRepository $repository): Response
    {
        return $this->render('meeting/index.html.twig', [
            'meetings' => $repository->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/meetings', name: 'app_meeting_create', methods: ['POST'])]
    public function create(Request $request): Response
    {
        if (!$this->isCsrfTokenValid('meeting_create', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Ungültiges Formular-Token.');

            return $this->redirectToRoute('app_meeting_index');
        }

        $title = trim((string) $request->request->get('title'));
        $goal = trim((string) $request->request->get('goal'));

        if ('' === $title || '' === $goal) {
            $this->addFlash('error', 'Bitte Titel und Ziel angeben.');

            return $this->redirectToRoute('app_meeting_index');
        }

        $meeting = $this->meetings->create($this->currentUser(), $title, $goal);

        return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
    }

    #[Route('/meetings/{id}', name: 'app_meeting_show', methods: ['GET'])]
    public function show(
        Meeting $meeting,
        MeetingMessageRepository $messages,
        MeetingParticipantRepository $participants,
        AgentTaskRepository $tasks,
    ): Response {
        return $this->render('meeting/show.html.twig', [
            'meeting' => $meeting,
            'messages' => $messages->findThread($meeting),
            'participants' => $participants->findBy(['meeting' => $meeting]),
            'tasks' => $tasks->findBy(['meeting' => $meeting], ['createdAt' => 'ASC']),
        ]);
    }

    #[Route('/meetings/{id}/start', name: 'app_meeting_start', methods: ['POST'])]
    public function start(Request $request, Meeting $meeting, MessageBusInterface $bus): Response
    {
        if (!$this->isCsrfTokenValid('meeting_control', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Ungültiges Formular-Token.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }
        $alreadyRunning = $meeting->status->value !== 'created';
        if (!$alreadyRunning) {
            $this->meetings->start($meeting);
        }
        $bus->dispatch(new PlanMeetingMessage((int) $meeting->id));

        return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
    }

    #[Route('/meetings/{id}/messages', name: 'app_meeting_message', methods: ['POST'])]
    public function message(Request $request, Meeting $meeting, MessageBusInterface $bus): Response
    {
        if (!$this->isCsrfTokenValid('meeting_message', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Ungültiges Formular-Token.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }

        if ($meeting->isFinished()) {
            $this->addFlash('error', 'Das Meeting ist bereits beendet.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }

        $content = trim((string) $request->request->get('content'));
        if ('' === $content) {
            $this->addFlash('error', 'Bitte eine Nachricht eingeben.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }

        $message = $this->meetings->postUserMessage($meeting, $this->currentUser(), $content);
        $bus->dispatch(new ModerateMeetingMessage((int) $meeting->id, $message->id));

        return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
    }

    #[Route('/meetings/{id}/pause', name: 'app_meeting_pause', methods: ['POST'])]
    public function pause(Request $request, Meeting $meeting): Response
    {
        if (!$this->isCsrfTokenValid('meeting_control', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Ungültiges Formular-Token.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }
        $this->meetings->pause($meeting);

        return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
    }

    #[Route('/meetings/{id}/resume', name: 'app_meeting_resume', methods: ['POST'])]
    public function resume(Request $request, Meeting $meeting, MessageBusInterface $bus): Response
    {
        if (!$this->isCsrfTokenValid('meeting_control', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Ungültiges Formular-Token.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }
        $this->meetings->resume($meeting);
        $bus->dispatch(new ModerateMeetingMessage((int) $meeting->id));

        return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
    }

    #[Route('/meetings/{id}/cancel', name: 'app_meeting_cancel', methods: ['POST'])]
    public function cancel(Request $request, Meeting $meeting): Response
    {
        if (!$this->isCsrfTokenValid('meeting_control', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Ungültiges Formular-Token.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }
        $this->meetings->cancel($meeting);

        return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
    }

    #[Route('/meetings/{id}/complete', name: 'app_meeting_complete', methods: ['POST'])]
    public function complete(Request $request, Meeting $meeting): Response
    {
        if (!$this->isCsrfTokenValid('meeting_control', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Ungültiges Formular-Token.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }
        $this->meetings->complete($meeting);

        return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
    }

    #[Route('/tasks/{id}/retry', name: 'app_meeting_task_retry', methods: ['POST'])]
    public function retryTask(Request $request, AgentTask $task, MessageBusInterface $bus): Response
    {
        $meeting = $task->meeting;
        if (!$this->isCsrfTokenValid('meeting_control', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Ungültiges Formular-Token.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }

        if ($meeting->isFinished() || AgentTaskStatus::Failed !== $task->status) {
            $this->addFlash('error', 'Nur fehlgeschlagene Aufgaben in laufenden Meetings können wiederholt werden.');

            return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
        }

        $task->status = AgentTaskStatus::Queued;
        $this->em->flush();
        $bus->dispatch(new \App\Message\ExecuteAgentTaskMessage((int) $task->id));

        return $this->redirectToRoute('app_meeting_show', ['id' => $meeting->id]);
    }

    #[Route('/meetings/{id}/tasks.json', name: 'app_meeting_tasks_json', methods: ['GET'])]
    public function tasksJson(Meeting $meeting, AgentTaskRepository $tasks): Response
    {
        $this->assertMeetingAccess($meeting);

        $items = [];
        foreach ($tasks->findBy(['meeting' => $meeting], ['createdAt' => 'ASC']) as $task) {
            $items[] = [
                'id' => $task->id,
                'key' => $task->taskKey,
                'title' => $task->title,
                'agent' => $task->agent->agentKey,
                'status' => $task->status->value,
                'depends_on' => array_map(static fn ($dependency) => $dependency->id, $task->getDependencies()),
            ];
        }

        return $this->json(['tasks' => $items]);
    }

    #[Route('/meetings/{id}/events', name: 'app_meeting_events', methods: ['GET'])]
    public function events(Meeting $meeting, Request $request, AgentEventRepository $events): Response
    {
        $this->assertMeetingAccess($meeting);

        $after = max(0, (int) $request->query->get('after', 0));
        $items = [];
        foreach ($events->findBy(['meeting' => $meeting], ['sequence' => 'ASC']) as $event) {
            if ($event->sequence > $after) {
                $items[] = [
                    'eventId' => $event->id,
                    'meetingId' => $meeting->id,
                    'sequence' => $event->sequence,
                    'type' => $event->eventType,
                    'occurredAt' => $event->occurredAt->format(DATE_ATOM),
                    'payload' => $event->payload,
                ];
            }
        }

        return $this->json(['events' => $items]);
    }

    #[Route('/meetings/{id}/stream', name: 'app_meeting_stream', methods: ['GET'])]
    public function eventStream(Meeting $meeting, AgentEventRepository $events): StreamedResponse
    {
        $this->assertMeetingAccess($meeting);

        $meetingId = (int) $meeting->id;
        $lastSequence = $events->nextSequence($meetingId) - 1;

        return new StreamedResponse(function () use ($events, $meetingId, &$lastSequence): void {
            // Server-Sent Events: Die Datenbank bleibt die Wahrheit; der Stream
            // liefert nur Benachrichtigungen ueber neue Events. Der Client lud
            // beim Verbindungsabbruch ueber /events?after= nach.
            echo "retry: 3000\n\n";
            flush();

            $startedAt = time();
            while (true) {
                if (\connection_aborted()) {
                    break;
                }

                $next = $events->nextSequence($meetingId) - 1;
                if ($next > $lastSequence) {
                    for ($seq = $lastSequence + 1; $seq <= $next; ++$seq) {
                        $event = $events->findOneBy(['meeting' => $meetingId, 'sequence' => $seq]);
                        if (null === $event) {
                            continue;
                        }
                        echo 'data: '.json_encode([
                            'eventId' => $event->id,
                            'meetingId' => $meetingId,
                            'sequence' => $event->sequence,
                            'type' => $event->eventType,
                        ], JSON_THROW_ON_ERROR)."\n\n";
                    }
                    $lastSequence = $next;
                    flush();
                }

                if (time() - $startedAt >= 55) {
                    break; // Verbindungsaufbau neu, der Client verbindet sich automatisch
                }
                sleep(2);
            }
        }, 200, [
            'Content-Type' => 'text/event-stream',
            'Cache-Control' => 'no-cache',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    #[Route('/meetings/{id}/updates', name: 'app_meeting_updates', methods: ['GET'])]
    public function updates(Meeting $meeting, MeetingMessageRepository $messages, AgentTaskRepository $tasks): Response
    {
        $this->assertMeetingAccess($meeting);

        return $this->json([
            'status' => $meeting->status->value,
            'thread' => $this->renderView('meeting/_thread.html.twig', [
                'meeting' => $meeting,
                'messages' => $messages->findThread($meeting),
            ]),
            'tasks' => $this->renderView('meeting/_tasks.html.twig', [
                'meeting' => $meeting,
                'tasks' => $tasks->findBy(['meeting' => $meeting], ['createdAt' => 'ASC']),
            ]),
        ]);
    }

    #[Route('/meetings/{id}/voice/transcriptions', name: 'app_meeting_voice_upload', methods: ['POST'])]
    public function voiceUpload(Request $request, Meeting $meeting, MessageBusInterface $bus): Response
    {
        $this->assertMeetingAccess($meeting);

        if (!$this->isCsrfTokenValid('meeting_voice', (string) $request->request->get('_token'))) {
            return $this->json(['error' => 'Ungültiges Token.'], 403);
        }

        if ($meeting->isFinished()) {
            return $this->json(['error' => 'Das Meeting ist bereits beendet.'], 409);
        }

        $file = $request->files->get('audio');
        if (!$file instanceof \Symfony\Component\HttpFoundation\File\UploadedFile) {
            return $this->json(['error' => 'Keine Audiodatei erhalten.'], 400);
        }

        // Inhaltbasierte Schaetzung als Sicherheitsnetz (Text-Uploads werden
        // abgelehnt),Client-Mime als deklarativer Typ gegen die Allowlist.
        $guessed = strtolower((string) $file->getMimeType());
        $mimeType = strtolower((string) $file->getClientMimeType());
        if (str_starts_with($guessed, 'text/')) {
            return $this->json(['error' => 'Ungültiges Audioformat.'], 415);
        }
        if (!\in_array($mimeType, VoiceSession::ALLOWED_MIME, true)) {
            return $this->json(['error' => 'Ungültiges Audioformat.'], 415);
        }
        if ($file->getSize() > VoiceSession::MAX_BYTES) {
            return $this->json(['error' => 'Aufnahme zu groß (maximal 5 MiB).'], 413);
        }

        $session = new VoiceSession();
        $session->meeting = $meeting;
        $session->mimeType = $mimeType;

        // Sichere, zufaellige Ablage im var/-Bereich (nicht oeffentlich erreichbar)
        $dir = $this->getParameter('kernel.project_dir').'/var/voice';
        if (!is_dir($dir)) {
            @mkdir($dir, 0o700, true);
        }
        $name = bin2hex(random_bytes(16)).'.audio';
        $file->move($dir, $name);
        $session->audioFile = $dir.'/'.$name;

        $this->em->persist($session);
        $this->em->flush();

        $bus->dispatch(new ProcessVoiceInputMessage((int) $session->id));

        return $this->json(['voiceSessionId' => $session->id], 201);
    }

    #[Route('/voice/sessions/{id}', name: 'app_meeting_voice_status', methods: ['GET'])]
    public function voiceStatus(VoiceSession $session): Response
    {
        $this->assertMeetingAccess($session->meeting);

        return $this->json([
            'id' => $session->id,
            'status' => $session->status->value,
            'transcript' => VoiceSessionStatus::Transcribed === $session->status ? $session->transcript : null,
        ]);
    }

    #[Route('/voice/sessions/{id}/discard', name: 'app_meeting_voice_discard', methods: ['POST'])]
    public function voiceDiscard(Request $request, VoiceSession $session): Response
    {
        $this->assertMeetingAccess($session->meeting);

        if (!$this->isCsrfTokenValid('meeting_voice', (string) $request->request->get('_token'))) {
            return $this->json(['error' => 'Ungültiges Token.'], 403);
        }

        if (null !== $session->audioFile && is_file($session->audioFile)) {
            @unlink($session->audioFile);
        }
        $session->audioFile = null;
        if (VoiceSessionStatus::Transcribed !== $session->status) {
            $session->status = VoiceSessionStatus::Discarded;
        }
        $this->em->flush();

        return $this->json(['status' => 'ok']);
    }

    private function assertMeetingAccess(Meeting $meeting): void
    {
        if ($this->currentUser()->id !== $meeting->createdBy->id) {
            throw $this->createAccessDeniedException('Dieses Meeting gehört einem anderen Benutzer.');
        }
    }

    private function currentUser(): \App\Entity\User
    {
        $user = parent::getUser();
        \assert($user instanceof \App\Entity\User);

        return $user;
    }
}
