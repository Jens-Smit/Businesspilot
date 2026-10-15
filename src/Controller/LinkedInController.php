<?php

namespace App\Controller;

use App\Entity\LinkedInAccount;
use App\Entity\LinkedInComment;
use App\Entity\LinkedInInvitation;
use App\Entity\LinkedInMessage;
use App\Entity\LinkedInPost;
use App\Enum\LinkedInDirection;
use App\Enum\LinkedInInvitationStatus;
use App\Form\LinkedInInvitationType;
use App\Form\LinkedInMessageType;
use App\Form\LinkedInPostType;
use App\Repository\LinkedInAccountRepository;
use App\Repository\LinkedInInvitationRepository;
use App\Repository\LinkedInMessageRepository;
use App\Repository\LinkedInPostRepository;
use App\Service\LinkedIn\LinkedInClient;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;

#[Route('/linkedin')]
final class LinkedInController extends AbstractController
{
    private const SCOPES = ['openid', 'profile', 'w_member_social', 'r_member_social', 'rw_messages'];

    #[Route('', name: 'app_linkedin_index', methods: ['GET'])]
    public function index(LinkedInAccountRepository $accounts, LinkedInPostRepository $posts, LinkedInInvitationRepository $invitations): Response
    {
        $account = $accounts->findFirst();

        return $this->render('linkedin/index.html.twig', [
            'account' => $account,
            'posts' => $account ? $posts->findLatest(5) : [],
            'openInvitations' => $account ? $invitations->findBy(['status' => LinkedInInvitationStatus::Pending->value]) : [],
        ]);
    }

    #[Route('/connect', name: 'app_linkedin_connect', methods: ['GET'])]
    public function connect(SessionInterface $session, LinkedInClient $client): RedirectResponse
    {
        $state = bin2hex(random_bytes(16));
        $session->set('linkedin_state', $state);

        $url = $client->getAuthorizationUrl(
            $this->generateUrl('app_linkedin_callback', [], UrlGeneratorInterface::ABSOLUTE_URL),
            $state,
            self::SCOPES,
        );

        return $this->redirect($url);
    }

    #[Route('/callback', name: 'app_linkedin_callback', methods: ['GET'])]
    public function callback(Request $request, SessionInterface $session, LinkedInClient $client, LinkedInAccountRepository $accounts, EntityManagerInterface $em): Response
    {
        $error = $request->query->get('error');
        if ($error) {
            $this->addFlash('error', 'LinkedIn hat die Verbindung abgelehnt: '.$request->query->get('error_description', $error));

            return $this->redirectToRoute('app_linkedin_index');
        }

        $state = (string) $request->query->get('state');
        if (!$state || !hash_equals((string) $session->remove('linkedin_state'), $state)) {
            $this->addFlash('error', 'Ungültiger OAuth-State – bitte erneut verbinden.');

            return $this->redirectToRoute('app_linkedin_index');
        }

        try {
            $tokens = $client->exchangeCode(
                (string) $request->query->get('code'),
                $this->generateUrl('app_linkedin_callback', [], UrlGeneratorInterface::ABSOLUTE_URL),
            );
            $userinfo = $client->getUserInfo($tokens['access_token']);

            $memberUrn = 'urn:li:person:'.$userinfo['sub'];
            $account = $accounts->findOneBy(['memberUrn' => $memberUrn]) ?? new LinkedInAccount();
            $account->memberUrn = $memberUrn;
            $account->name = $userinfo['name'] ?? $userinfo['given_name'] ?? $memberUrn;
            $account->headline = $userinfo['headline'] ?? null;
            $account->email = $userinfo['email'] ?? null;
            $account->accessToken = $tokens['access_token'];
            $account->refreshToken = $tokens['refresh_token'] ?? null;
            $account->scopes = $tokens['scope'] ?? implode(' ', self::SCOPES);
            $account->expiresAt = (new \DateTimeImmutable())->modify('+'.$tokens['expires_in'].' seconds');

            $em->persist($account);
            $em->flush();
            $this->addFlash('success', 'Mit LinkedIn verbunden als '.$account->name.'.');
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Verbindung fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_linkedin_index');
    }

    #[Route('/disconnect', name: 'app_linkedin_disconnect', methods: ['POST'])]
    public function disconnect(Request $request, LinkedInAccountRepository $accounts, EntityManagerInterface $em): Response
    {
        $account = $accounts->findFirst();
        if ($account && $this->isCsrfTokenValid('linkedin_disconnect', (string) $request->request->get('_token'))) {
            $em->remove($account);
            $em->flush();
            $this->addFlash('success', 'LinkedIn-Verbindung getrennt. Beiträge und Verläufe wurden mitgelöscht.');
        }

        return $this->redirectToRoute('app_linkedin_index');
    }

    #[Route('/posts', name: 'app_linkedin_posts', methods: ['GET'])]
    public function posts(LinkedInAccountRepository $accounts, LinkedInPostRepository $posts): Response
    {
        $account = $accounts->findFirst();

        return $this->render('linkedin/posts.html.twig', [
            'account' => $account,
            'posts' => $posts->findLatest(),
        ]);
    }

    #[Route('/posts/new', name: 'app_linkedin_post_new', methods: ['GET', 'POST'])]
    public function newPost(Request $request, LinkedInAccountRepository $accounts, LinkedInClient $client, EntityManagerInterface $em): Response
    {
        $account = $accounts->findFirst();
        if (!$account) {
            $this->addFlash('error', 'Bitte zuerst dein LinkedIn-Profil verbinden.');

            return $this->redirectToRoute('app_linkedin_index');
        }

        $post = new LinkedInPost();
        $post->account = $account;
        $form = $this->createForm(LinkedInPostType::class, $post);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                set_time_limit(60);
                $post->urn = $client->createPost($account, $post->content);
                $post->published = true;
                $post->postedAt = new \DateTimeImmutable();
                $this->addFlash('success', 'Beitrag veröffentlicht.');
            } catch (\Throwable $e) {
                $post->error = $e->getMessage();
                $this->addFlash('error', 'Veröffentlichen fehlgeschlagen: '.$e->getMessage());
            }
            $em->persist($post);
            $em->flush();

            return $this->redirectToRoute('app_linkedin_posts');
        }

        return $this->render('linkedin/post_form.html.twig', ['form' => $form, 'title' => 'Neuer LinkedIn-Beitrag']);
    }

    #[Route('/posts/{id}', name: 'app_linkedin_post_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function showPost(LinkedInPost $post): Response
    {
        return $this->render('linkedin/post_show.html.twig', ['post' => $post]);
    }

    #[Route('/posts/{id}/comments/sync', name: 'app_linkedin_comments_sync', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function syncComments(LinkedInPost $post, Request $request, LinkedInClient $client, LinkedInAccountRepository $accounts, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('li_sync_comments'.$post->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $account = $accounts->findFirst();
        if (!$account || !$post->urn) {
            $this->addFlash('error', 'Für diesen Beitrag können keine Kommentare abgerufen werden (nicht veröffentlicht oder nicht verbunden).');

            return $this->redirectToRoute('app_linkedin_post_show', ['id' => $post->id]);
        }

        try {
            $new = 0;
            foreach ($client->fetchComments($account, $post->urn) as $data) {
                if ($em->getRepository(LinkedInComment::class)->existsForPost($post->id, $data['urn'] ?? null)) {
                    continue;
                }
                $comment = new LinkedInComment();
                $comment->post = $post;
                $comment->urn = $data['urn'];
                $comment->authorName = $data['authorName'];
                $comment->authorUrn = $data['authorUrn'];
                $comment->content = $data['content'];
                $comment->createdAt = $data['createdAt'] ?? new \DateTimeImmutable();
                $em->persist($comment);
                ++$new;
            }
            $em->flush();
            $this->addFlash('success', $new.' neue Kommentare abgerufen.');
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Abruf fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_linkedin_post_show', ['id' => $post->id]);
    }

    #[Route('/comments/{id}/reply', name: 'app_linkedin_comment_reply', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function reply(LinkedInComment $comment, Request $request, LinkedInClient $client, LinkedInAccountRepository $accounts, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('li_reply'.$comment->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $text = trim((string) $request->request->get('reply'));
        $account = $accounts->findFirst();
        if ('' === $text) {
            $this->addFlash('error', 'Bitte eine Antwort eingeben.');
        } elseif (!$account || !$comment->post->urn) {
            $this->addFlash('error', 'Antwort nicht möglich (Beitrag nicht veröffentlicht oder Konto nicht verbunden).');
        } else {
            try {
                $client->addComment($account, $comment->post->urn, $text);
                $comment->replied = true;
                $comment->ourReply = $text;
                $comment->repliedAt = new \DateTimeImmutable();
                $em->flush();
                $this->addFlash('success', 'Antwort auf LinkedIn veröffentlicht.');
            } catch (\Throwable $e) {
                $this->addFlash('error', 'Antwort fehlgeschlagen: '.$e->getMessage());
            }
        }

        return $this->redirectToRoute('app_linkedin_post_show', ['id' => $comment->post->id]);
    }

    #[Route('/messages', name: 'app_linkedin_messages', methods: ['GET'])]
    public function messages(Request $request, LinkedInAccountRepository $accounts, LinkedInMessageRepository $messages): Response
    {
        $account = $accounts->findFirst();
        if (!$account) {
            return $this->render('linkedin/messages.html.twig', ['account' => null, 'conversations' => [], 'thread' => [], 'active' => null]);
        }

        $conversations = $messages->findConversations();
        $active = $request->query->get('c');
        $thread = $active ? $messages->findByConversation($active) : ($conversations[0]['key'] ?? null ? $messages->findByConversation($conversations[0]['key']) : []);

        return $this->render('linkedin/messages.html.twig', [
            'account' => $account,
            'conversations' => $conversations,
            'thread' => $thread,
            'active' => $active ?: ($conversations[0]['key'] ?? null),
        ]);
    }

    #[Route('/messages/sync', name: 'app_linkedin_messages_sync', methods: ['POST'])]
    public function syncMessages(Request $request, LinkedInClient $client, LinkedInAccountRepository $accounts, LinkedInMessageRepository $messages, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('li_sync_messages', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $account = $accounts->findFirst();
        if (!$account) {
            $this->addFlash('error', 'Bitte zuerst dein LinkedIn-Profil verbinden.');
        } else {
            try {
                $conversations = $client->listConversations($account);
                $new = 0;
                foreach ($conversations as $conversation) {
                    foreach ($client->fetchConversationMessages($account, $conversation['urn']) as $msg) {
                        $urn = $msg['urn'];
                        if (!$urn) {
                            continue;
                        }
                        $existing = $messages->createQueryBuilder('m')
                            ->select('m.id')
                            ->andWhere('m.conversationUrn = :c')->setParameter('c', $conversation['urn'])
                            ->andWhere('m.content = :t')->setParameter('t', $msg['content'])
                            ->setMaxResults(1)
                            ->getQuery()
                            ->getOneOrNullResult();
                        if ($existing) {
                            continue;
                        }
                        $entity = new LinkedInMessage();
                        $entity->account = $account;
                        $entity->conversationUrn = $conversation['urn'];
                        $entity->participantUrn = $msg['sender'] ?? '';
                        $entity->participantName = $conversation['participants'];
                        $entity->direction = ($msg['sender'] === $account->memberUrn) ? LinkedInDirection::Outbound : LinkedInDirection::Inbound;
                        $entity->content = $msg['content'];
                        $entity->sentAt = $msg['sentAt'];
                        $entity->createdAt = $msg['sentAt'] ?? new \DateTimeImmutable();
                        $em->persist($entity);
                        ++$new;
                    }
                }
                $em->flush();
                $this->addFlash('success', $new.' neue Nachrichten abgerufen.');
            } catch (\Throwable $e) {
                $this->addFlash('error', 'Abruf fehlgeschlagen: '.$e->getMessage());
            }
        }

        return $this->redirectToRoute('app_linkedin_messages');
    }

    #[Route('/messages/send', name: 'app_linkedin_message_send', methods: ['POST'])]
    public function sendMessage(Request $request, LinkedInClient $client, LinkedInAccountRepository $accounts, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('li_send_message', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $account = $accounts->findFirst();
        $urn = trim((string) $request->request->get('participantUrn'));
        $name = trim((string) $request->request->get('participantName'));
        $text = trim((string) $request->request->get('content'));

        if (!$account || '' === $urn || '' === $text) {
            $this->addFlash('error', 'Konto, Kontakt-URN und Nachricht sind erforderlich.');
        } else {
            $message = new LinkedInMessage();
            $message->account = $account;
            $message->direction = LinkedInDirection::Outbound;
            $message->participantUrn = $urn;
            $message->participantName = '' !== $name ? $name : null;
            $message->content = $text;
            try {
                $client->sendMessage($account, $urn, $text);
                $message->sentAt = new \DateTimeImmutable();
                $this->addFlash('success', 'Nachricht auf LinkedIn gesendet.');
            } catch (\Throwable $e) {
                $message->error = $e->getMessage();
                $this->addFlash('error', 'Senden fehlgeschlagen: '.$e->getMessage());
            }
            $em->persist($message);
            $em->flush();
        }

        return $this->redirectToRoute('app_linkedin_messages');
    }

    #[Route('/invitations', name: 'app_linkedin_invitations', methods: ['GET'])]
    public function invitations(LinkedInAccountRepository $accounts, LinkedInInvitationRepository $invitations): Response
    {
        $account = $accounts->findFirst();

        return $this->render('linkedin/invitations.html.twig', [
            'account' => $account,
            'invitations' => $account ? $invitations->findBy([], ['createdAt' => 'DESC']) : [],
            'form' => $this->createForm(LinkedInInvitationType::class)->createView(),
        ]);
    }

    #[Route('/invitations/send', name: 'app_linkedin_invitation_send', methods: ['POST'])]
    public function sendInvitation(Request $request, LinkedInClient $client, LinkedInAccountRepository $accounts, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('li_send_invitation', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $account = $accounts->findFirst();
        if (!$account) {
            $this->addFlash('error', 'Bitte zuerst dein LinkedIn-Profil verbinden.');

            return $this->redirectToRoute('app_linkedin_index');
        }

        $invitation = new LinkedInInvitation();
        $invitation->account = $account;
        $form = $this->createForm(LinkedInInvitationType::class, $invitation);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $client->sendInvitation($account, $invitation->targetUrn, $invitation->note);
                $invitation->status = LinkedInInvitationStatus::Pending;
                $invitation->sentAt = new \DateTimeImmutable();
                $invitation->error = null;
                $this->addFlash('success', 'Kontaktanfrage gesendet.');
            } catch (\Throwable $e) {
                $invitation->status = LinkedInInvitationStatus::Failed;
                $invitation->error = $e->getMessage();
                $this->addFlash('error', 'Kontaktanfrage fehlgeschlagen: '.$e->getMessage());
            }
            $em->persist($invitation);
            $em->flush();
        } else {
            $this->addFlash('error', 'Bitte alle Pflichtfelder ausfüllen.');
        }

        return $this->redirectToRoute('app_linkedin_invitations');
    }
}
