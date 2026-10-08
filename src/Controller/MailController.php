<?php

namespace App\Controller;

use App\Entity\Customer;
use App\Entity\EmailMessage;
use App\Enum\MailDirection;
use App\Enum\MailStatus;
use App\Enum\MailType;
use App\Form\MailDraftType;
use App\Repository\CustomerRepository;
use App\Repository\EmailMessageRepository;
use App\Service\Ai\DraftCorrector;
use App\Service\Ai\EmailGenerator;
use App\Service\Mail\EmailSender;
use App\Service\Mail\MailSync;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/mails')]
final class MailController extends AbstractController
{
    #[Route('', name: 'app_mail_index', methods: ['GET'])]
    public function index(Request $request, EmailMessageRepository $repo): Response
    {
        $box = (string) $request->query->get('box', 'inbox');
        $box = \in_array($box, ['inbox', 'drafts', 'sent'], true) ? $box : 'inbox';

        return $this->render('mail/index.html.twig', ['box' => $box, 'mails' => $repo->findByBox($box)]);
    }

    #[Route('/new', name: 'app_mail_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, CustomerRepository $customers): Response
    {
        $mail = new EmailMessage();
        $mail->type = MailType::Manual;
        $customerId = $request->query->getInt('customer');
        if ($customerId && ($customer = $customers->find($customerId))) {
            $mail->customer = $customer;
            $mail->toAddress = $customer->contactEmail;
        }

        $form = $this->createForm(MailDraftType::class, $mail, ['with_customer' => true]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($mail);
            $em->flush();
            $this->addFlash('success', 'Entwurf gespeichert.');

            return $this->redirectToRoute('app_mail_show', ['id' => $mail->id]);
        }

        return $this->render('mail/form.html.twig', ['form' => $form, 'mail' => $mail, 'title' => 'Neue E-Mail']);
    }

    #[Route('/fetch', name: 'app_mail_fetch', methods: ['POST'])]
    public function fetch(Request $request, MailSync $sync): Response
    {
        if (!$this->isCsrfTokenValid('fetch', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        try {
            set_time_limit(0);
            $r = $sync->run();
            $this->addFlash('success', \sprintf('%d neue Mails abgerufen, %d davon einem Kunden zugeordnet.', $r['new'], $r['matched']));
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Abruf fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_mail_index', ['box' => 'inbox']);
    }

    #[Route('/{id}', name: 'app_mail_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(EmailMessage $mail, EntityManagerInterface $em): Response
    {
        if ($mail->isInbound() && null === $mail->readAt) {
            $mail->readAt = new \DateTimeImmutable();
            $em->flush();
        }

        return $this->render('mail/show.html.twig', ['mail' => $mail]);
    }

    #[Route('/{id}/edit', name: 'app_mail_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(EmailMessage $mail, Request $request, EntityManagerInterface $em): Response
    {
        if (!$mail->isDraft()) {
            $this->addFlash('error', 'Nur Entwürfe können bearbeitet werden.');

            return $this->redirectToRoute('app_mail_show', ['id' => $mail->id]);
        }

        $form = $this->createForm(MailDraftType::class, $mail);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Entwurf gespeichert.');

            return $this->redirectToRoute('app_mail_show', ['id' => $mail->id]);
        }

        return $this->render('mail/form.html.twig', ['form' => $form, 'mail' => $mail, 'title' => 'Entwurf bearbeiten']);
    }

    #[Route('/{id}/send', name: 'app_mail_send', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function send(EmailMessage $mail, Request $request, EmailSender $sender): Response
    {
        // Versand NUR durch bewusste User-Aktion: POST + CSRF-Token.
        if (!$this->isCsrfTokenValid('send'.$mail->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        try {
            $sender->send($mail);
            $this->addFlash('success', 'E-Mail an '.$mail->toAddress.' gesendet.');
        } catch (\Throwable $e) {
            $this->addFlash('error', $e->getMessage());

            return $this->redirectToRoute('app_mail_show', ['id' => $mail->id]);
        }

        return $this->redirectToRoute('app_mail_index', ['box' => 'drafts']);
    }

    #[Route('/{id}/delete', name: 'app_mail_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(EmailMessage $mail, Request $request, EntityManagerInterface $em): Response
    {
        $box = $mail->isInbound() ? 'inbox' : ($mail->isDraft() ? 'drafts' : 'sent');
        if ($this->isCsrfTokenValid('delete'.$mail->id, (string) $request->request->get('_token'))) {
            $em->remove($mail);
            $em->flush();
            $this->addFlash('success', 'Nachricht gelöscht.');
        }

        return $this->redirectToRoute('app_mail_index', ['box' => $box]);
    }

    #[Route('/{id}/reply', name: 'app_mail_reply', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function reply(EmailMessage $mail, Request $request, EntityManagerInterface $em, EmailGenerator $generator): Response
    {
        if (!$this->isCsrfTokenValid('reply'.$mail->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }

        try {
            if ('ai' === $request->request->get('mode')) {
                set_time_limit(120);
                $draft = $generator->generateReply($mail);
            } else {
                $draft = new EmailMessage();
                $draft->customer = $mail->customer;
                $draft->direction = MailDirection::Outbound;
                $draft->status = MailStatus::Draft;
                $draft->type = MailType::Reply;
                $draft->subject = preg_match('/^(re|aw):/i', $mail->subject) ? $mail->subject : 'Re: '.$mail->subject;
                $draft->toAddress = $mail->fromAddress;
                $draft->inReplyTo = $mail->messageId;
                $draft->body = "\n\n\n> ".str_replace("\n", "\n> ", mb_substr($mail->body, 0, 2000));
            }
            $em->persist($draft);
            $em->flush();

            return $this->redirectToRoute('app_mail_edit', ['id' => $draft->id]);
        } catch (\Throwable $e) {
            $this->addFlash('error', $e->getMessage());

            return $this->redirectToRoute('app_mail_show', ['id' => $mail->id]);
        }
    }
    #[Route('/{id}/ai-correct', name: 'app_mail_ai_correct', requirements: ['id' => '\\d+'], methods: ['POST'])]
    public function aiCorrect(EmailMessage $mail, Request $request, EntityManagerInterface $em, DraftCorrector $corrector): Response
    {
        if (!$mail->isDraft()) {
            $this->addFlash('error', 'Nur Entw\u00fcrfe k\u00f6nnen korrigiert werden.');
            return $this->redirectToRoute('app_mail_show', ['id' => $mail->id]);
        }
        if (!$this->isCsrfTokenValid('ai_correct'.$mail->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        try {
            set_time_limit(120);
            $corrector->correct($mail);
            $em->flush();
            $this->addFlash('success', 'Entwurf wurde von der KI korrigiert.');
        } catch (\Throwable $e) {
            $this->addFlash('error', 'KI-Korrektur fehlgeschlagen: '.$e->getMessage());
        }
        return $this->redirectToRoute('app_mail_edit', ['id' => $mail->id]);
    }
}
