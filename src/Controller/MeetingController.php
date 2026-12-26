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

    private function currentUser(): \App\Entity\User
    {
        $user = parent::getUser();
        \assert($user instanceof \App\Entity\User);

        return $user;
    }
}
