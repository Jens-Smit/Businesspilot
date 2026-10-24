<?php

namespace App\Controller;

use App\Entity\SupportIssueDraft;
use App\Entity\SupportMessage;
use App\Entity\SupportTicket;
use App\Enum\SupportIssueStatus;
use App\Enum\SupportMessageDirection;
use App\Enum\SupportMessageStatus;
use App\Enum\SupportTicketStatus;
use App\Form\SupportIssueDraftType;
use App\Form\SupportReplyDraftType;
use App\Form\SupportTicketType;
use App\Repository\SupportIssueDraftRepository;
use App\Repository\SupportMessageRepository;
use App\Repository\SupportTicketRepository;
use App\Service\Support\GithubIssueCreator;
use App\Service\Support\HelpKnowledgeSync;
use App\Service\Support\SupportMailSender;
use App\Service\Support\SupportMailSync;
use App\Service\Support\SupportTriage;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/support')]
final class SupportController extends AbstractController
{
    #[Route('', name: 'app_support_dashboard', methods: ['GET'])]
    public function dashboard(
        SupportTicketRepository $tickets,
        SupportMessageRepository $messages,
        SupportIssueDraftRepository $issues,
    ): Response {
        $byStatus = $tickets->countByStatus();

        return $this->render('support/dashboard.html.twig', [
            'openTickets' => $tickets->countOpen(),
            'newTickets' => $byStatus[SupportTicketStatus::New->value] ?? 0,
            'pendingReplies' => $messages->findPending(),
            'pendingIssues' => $issues->findPending(),
            'recentTickets' => $tickets->findRecent(8),
            'statuses' => SupportTicketStatus::cases(),
            'byStatus' => $byStatus,
        ]);
    }

    #[Route('/fetch', name: 'app_support_fetch', methods: ['POST'])]
    public function fetch(Request $request, SupportMailSync $sync): Response
    {
        if (!$this->isCsrfTokenValid('support_fetch', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (!$sync->isConfigured()) {
            $this->addFlash('error', 'Das Support-Postfach ist nicht konfiguriert (SUPPORT_IMAP_* / SUPPORT_MAIL_FROM_ADDRESS in .env.local setzen).');

            return $this->redirectToRoute('app_support_dashboard');
        }

        try {
            set_time_limit(0);
            $r = $sync->run();
            $this->addFlash('success', \sprintf('%d neue Support-Mails in %d Tickets. Antwort- und Issue-Entwürfe liegen zur Freigabe bereit.', $r['new'], $r['triaged']));
            foreach (\array_slice($r['errors'], 0, 3) as $err) {
                $this->addFlash('error', $err);
            }
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Abruf fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_support_dashboard');
    }

    #[Route('/sync-knowledge', name: 'app_support_sync_knowledge', methods: ['POST'])]
    public function syncKnowledge(Request $request, HelpKnowledgeSync $sync): Response
    {
        if (!$this->isCsrfTokenValid('support_sync_knowledge', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        try {
            set_time_limit(120);
            $r = $sync->sync();
            $this->addFlash('success', \sprintf('Wissensbasis synchronisiert: %d neu, %d aktualisiert, %d entfernt.', $r['created'], $r['updated'], $r['removed']));
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Synchronisierung fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_support_knowledge_index');
    }

    #[Route('/tickets', name: 'app_support_ticket_index', methods: ['GET'])]
    public function tickets(Request $request, SupportTicketRepository $repo): Response
    {
        $status = SupportTicketStatus::tryFrom((string) $request->query->get('status', ''));

        return $this->render('support/ticket/index.html.twig', [
            'tickets' => $repo->findByStatus($status),
            'statuses' => SupportTicketStatus::cases(),
            'current' => $status,
        ]);
    }

    #[Route('/ticket/{id}', name: 'app_support_ticket_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(
        SupportTicket $ticket,
        EntityManagerInterface $em,
        SupportMessageRepository $messages,
        SupportIssueDraftRepository $issues,
    ): Response {
        $readChanged = false;
        foreach ($messages->findBy(['ticket' => $ticket, 'direction' => SupportMessageDirection::Inbound]) as $inbound) {
            if (null === $inbound->readAt) {
                $inbound->readAt = new \DateTimeImmutable();
                $readChanged = true;
            }
        }
        if ($readChanged) {
            $em->flush();
        }

        return $this->render('support/ticket/show.html.twig', [
            'ticket' => $ticket,
            'messages' => $messages->findThread($ticket, 50),
            'pendingReply' => $messages->findPendingByTicket($ticket),
            'issueDrafts' => $issues->findByTicket($ticket),
        ]);
    }

    #[Route('/ticket/{id}/edit', name: 'app_support_ticket_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function ticketEdit(SupportTicket $ticket, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(SupportTicketType::class, $ticket);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $ticket->assignee = '' === trim((string) $ticket->assignee) ? null : trim((string) $ticket->assignee);
            if (\in_array($ticket->status, [SupportTicketStatus::Resolved, SupportTicketStatus::Closed], true)) {
                $ticket->closedAt ??= new \DateTimeImmutable();
            } else {
                $ticket->closedAt = null;
            }
            $ticket->updatedAt = new \DateTimeImmutable();
            $em->flush();
            $this->addFlash('success', 'Ticket aktualisiert.');

            return $this->redirectToRoute('app_support_ticket_show', ['id' => $ticket->id]);
        }

        return $this->render('support/ticket/edit.html.twig', ['form' => $form, 'ticket' => $ticket]);
    }

    #[Route('/ticket/{id}/triage', name: 'app_support_ticket_triage', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function triage(SupportTicket $ticket, Request $request, SupportTriage $triage): Response
    {
        if (!$this->isCsrfTokenValid('support_triage'.$ticket->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        try {
            set_time_limit(120);
            $triage->process($ticket);
            $this->addFlash('success', 'KI-Analyse abgeschlossen. Entwürfe liegen im Ticket zur Freigabe bereit.');
        } catch (\Throwable $e) {
            $this->addFlash('error', 'KI-Analyse fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_support_ticket_show', ['id' => $ticket->id]);
    }

    #[Route('/reply/{id}/edit', name: 'app_support_reply_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function replyEdit(SupportMessage $reply, Request $request, EntityManagerInterface $em): Response
    {
        if (!$reply->isPending()) {
            $this->addFlash('error', 'Nur Entwürfe in Freigabe können bearbeitet werden.');

            return $this->redirectToRoute('app_support_ticket_show', ['id' => $reply->ticket->id]);
        }

        $form = $this->createForm(SupportReplyDraftType::class, $reply);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Antwort-Entwurf gespeichert.');

            return $this->redirectToRoute('app_support_ticket_show', ['id' => $reply->ticket->id]);
        }

        return $this->render('support/reply/edit.html.twig', ['form' => $form, 'reply' => $reply]);
    }

    #[Route('/reply/{id}/send', name: 'app_support_reply_send', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function replySend(SupportMessage $reply, Request $request, SupportMailSender $sender): Response
    {
        // Versand NUR durch bewusste User-Aktion: Freigabe im Support-Dashboard (POST + CSRF-Token).
        if (!$this->isCsrfTokenValid('support_reply_send'.$reply->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        try {
            $sender->send($reply);
            $this->addFlash('success', 'Antwort an '.$reply->toAddress.' gesendet.');
        } catch (\Throwable $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_support_ticket_show', ['id' => $reply->ticket->id]);
    }

    #[Route('/reply/{id}/reject', name: 'app_support_reply_reject', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function replyReject(SupportMessage $reply, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('support_reply_reject'.$reply->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if ($reply->isPending()) {
            $reply->status = SupportMessageStatus::Rejected;
            $reply->decidedAt = new \DateTimeImmutable();
            $reply->ticket->updatedAt = new \DateTimeImmutable();
            $em->flush();
            $this->addFlash('success', 'Antwort-Entwurf abgelehnt.');
        }

        return $this->redirectToRoute('app_support_ticket_show', ['id' => $reply->ticket->id]);
    }

    #[Route('/issue/{id}/edit', name: 'app_support_issue_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function issueEdit(SupportIssueDraft $draft, Request $request, EntityManagerInterface $em): Response
    {
        if (SupportIssueStatus::PendingApproval !== $draft->status) {
            $this->addFlash('error', 'Nur Issue-Entwürfe in Freigabe können bearbeitet werden.');

            return $this->redirectToRoute('app_support_ticket_show', ['id' => $draft->ticket->id]);
        }

        $form = $this->createForm(SupportIssueDraftType::class, $draft);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Issue-Entwurf gespeichert.');

            return $this->redirectToRoute('app_support_ticket_show', ['id' => $draft->ticket->id]);
        }

        return $this->render('support/issue/edit.html.twig', ['form' => $form, 'draft' => $draft]);
    }

    #[Route('/issue/{id}/create', name: 'app_support_issue_create', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function issueCreate(SupportIssueDraft $draft, Request $request, GithubIssueCreator $creator, EntityManagerInterface $em): Response
    {
        // Erstellung NUR durch bewusste User-Aktion: Freigabe im Support-Dashboard (POST + CSRF-Token).
        if (!$this->isCsrfTokenValid('support_issue_create'.$draft->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (SupportIssueStatus::PendingApproval !== $draft->status) {
            $this->addFlash('error', 'Dieser Issue-Entwurf wurde bereits entschieden.');

            return $this->redirectToRoute('app_support_ticket_show', ['id' => $draft->ticket->id]);
        }

        try {
            $r = $creator->create($draft);
            $draft->status = SupportIssueStatus::Created;
            $draft->githubNumber = $r['number'];
            $draft->githubUrl = $r['url'];
            $draft->decidedAt = new \DateTimeImmutable();
            $draft->ticket->updatedAt = new \DateTimeImmutable();
            $em->flush();
            $this->addFlash('success', \sprintf('GitHub-Issue #%d erstellt: %s', $r['number'], $r['url']));
        } catch (\Throwable $e) {
            $this->addFlash('error', 'GitHub-Issue konnte nicht erstellt werden: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_support_ticket_show', ['id' => $draft->ticket->id]);
    }

    #[Route('/issue/{id}/reject', name: 'app_support_issue_reject', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function issueReject(SupportIssueDraft $draft, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('support_issue_reject'.$draft->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (SupportIssueStatus::PendingApproval === $draft->status) {
            $draft->status = SupportIssueStatus::Rejected;
            $draft->decidedAt = new \DateTimeImmutable();
            $draft->ticket->updatedAt = new \DateTimeImmutable();
            $em->flush();
            $this->addFlash('success', 'Issue-Entwurf abgelehnt.');
        }

        return $this->redirectToRoute('app_support_ticket_show', ['id' => $draft->ticket->id]);
    }
}
