<?php

namespace App\Controller;

use App\Entity\MarketingPost;
use App\Entity\MarketingTopic;
use App\Enum\MarketingChannel;
use App\Enum\MarketingPostStatus;
use App\Repository\MarketingPostRepository;
use App\Repository\MarketingTopicRepository;
use App\Service\Marketing\ImageGenerator;
use App\Service\Marketing\MarketingContentGenerator;
use App\Service\Marketing\MarketingPlanGenerator;
use App\Service\Marketing\MarketingPublisher;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/marketing')]
final class MarketingController extends AbstractController
{
    #[Route('', name: 'app_marketing_dashboard', methods: ['GET'])]
    public function dashboard(
        MarketingTopicRepository $topics,
        MarketingPostRepository $posts,
    ): Response {
        return $this->render('marketing/dashboard.html.twig', [
            'topics' => $topics->findBy([], ['createdAt' => 'ASC']),
            'plan' => $posts->findPlan(),
            'drafts' => $posts->countDrafts(),
            'scheduled' => $posts->countScheduled(),
            'published' => $posts->countPublished(),
            'failed' => $posts->findFailed(),
        ]);
    }

    #[Route('/plan', name: 'app_marketing_plan', methods: ['POST'])]
    public function plan(Request $request, MarketingPlanGenerator $generator): Response
    {
        if (!$this->isCsrfTokenValid('marketing_plan', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $prompt = trim((string) $request->request->get('prompt'));
        try {
            set_time_limit(300);
            $created = $generator->generate('' === $prompt ? null : $prompt);
            $this->addFlash('success', sprintf('Beitragsplan erstellt: %d neue Themenvorschläge. Passen Sie sie per Prompt an oder erzeugen Sie direkt Beiträge.', $created));
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Beitragsplan fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_marketing_dashboard');
    }

    #[Route('/topic/{id}/create', name: 'app_marketing_post_create', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function create(MarketingTopic $topic, Request $request, MarketingContentGenerator $generator): Response
    {
        if (!$this->isCsrfTokenValid('marketing_post'.$topic->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $channel = MarketingChannel::tryFrom((string) $request->request->get('channel'));
        if (null === $channel) {
            $this->addFlash('error', 'Unbekannter Kanal.');

            return $this->redirectToRoute('app_marketing_dashboard');
        }

        try {
            set_time_limit(300);
            $post = $generator->createPost($topic, $channel);
            $this->addFlash('success', 'Beitrag als Entwurf erstellt – prüfen Sie ihn in der Vorschau, vergeben Sie ein Ausführungsdatum und geben Sie ihn frei.');

            return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Beitrag konnte nicht erstellt werden: '.$e->getMessage());

            return $this->redirectToRoute('app_marketing_dashboard');
        }
    }

    #[Route('/post/{id}', name: 'app_marketing_post_preview', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function preview(MarketingPost $post): Response
    {
        return $this->render('marketing/post/preview.html.twig', ['post' => $post]);
    }

    #[Route('/post/{id}/refine', name: 'app_marketing_post_refine', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function refine(MarketingPost $post, Request $request, MarketingContentGenerator $generator): Response
    {
        if (!$this->isCsrfTokenValid('marketing_refine'.$post->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (!$post->isDraft()) {
            $this->addFlash('error', 'Nur Entwürfe in der Vorschau können per KI angepasst werden.');

            return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
        }
        $prompt = trim((string) $request->request->get('prompt'));
        if ('' === $prompt) {
            $this->addFlash('error', 'Bitte eine Anweisung für die KI eingeben.');

            return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
        }

        try {
            set_time_limit(300);
            $generator->refine($post, $prompt);
            $this->addFlash('success', 'Beitrag wurde mit der KI angepasst.');
        } catch (\Throwable $e) {
            $this->addFlash('error', 'KI-Anpassung fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
    }

    #[Route('/post/{id}/approve', name: 'app_marketing_post_approve', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function approve(MarketingPost $post, Request $request, EntityManagerInterface $em): Response
    {
        // Veröffentlichung NICHT hier: Freigabe merkt nur Ausführungsdatum und Status;
        // gesendet wird ausschließlich der Scheduler bzw. der Retry-Button (POST + CSRF-Token).
        if (!$this->isCsrfTokenValid('marketing_approve'.$post->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (!$post->isDraft()) {
            $this->addFlash('error', 'Dieser Beitrag wurde bereits entschieden.');

            return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
        }

        $raw = trim((string) $request->request->get('plannedAt'));
        try {
            $plannedAt = new \DateTimeImmutable($raw);
        } catch (\Throwable) {
            $this->addFlash('error', 'Bitte ein gültiges Ausführungsdatum mit Uhrzeit angeben.');

            return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
        }
        if ($plannedAt <= new \DateTimeImmutable('now')) {
            $this->addFlash('error', 'Das Ausführungsdatum muss in der Zukunft liegen.');

            return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
        }

        $post->plannedAt = $plannedAt;
        $post->status = MarketingPostStatus::Approved;
        $post->errorMessage = null;
        $post->updatedAt = new \DateTimeImmutable();
        $em->flush();
        $this->addFlash('success', sprintf('Beitrag freigegeben. Er wird am %s automatisch veröffentlicht.', $plannedAt->format('d.m.Y H:i')));

        return $this->redirectToRoute('app_marketing_dashboard');
    }

    #[Route('/post/{id}/image', name: 'app_marketing_post_image', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function image(MarketingPost $post, Request $request, ImageGenerator $images, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('marketing_image'.$post->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (!$post->isDraft()) {
            $this->addFlash('error', 'Das Bild kann nur bei Entwürfen neu generiert werden.');

            return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
        }

        try {
            set_time_limit(180);
            $post->imageUrl = $images->generate($post->imagePrompt ?? $post->title, 'marketing-post-'.($post->id ?? 0));
            $post->updatedAt = new \DateTimeImmutable();
            $em->flush();
            $this->addFlash('success', 'Beitragsbild generiert.');
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Bildgenerierung fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
    }

    #[Route('/post/{id}/retry', name: 'app_marketing_post_retry', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function retry(MarketingPost $post, Request $request, MarketingPublisher $publisher, EntityManagerInterface $em): Response
    {
        // Veröffentlichung NUR durch bewusste User-Aktion: Retry im Marketing-Dashboard (POST + CSRF-Token).
        if (!$this->isCsrfTokenValid('marketing_retry'.$post->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (MarketingPostStatus::Failed !== $post->status) {
            $this->addFlash('error', 'Nur fehlgeschlagene Beiträge können erneut veröffentlicht werden.');

            return $this->redirectToRoute('app_marketing_post_preview', ['id' => $post->id]);
        }

        try {
            set_time_limit(120);
            $url = $publisher->publish($post);
            $post->status = MarketingPostStatus::Published;
            $post->publishedAt = new \DateTimeImmutable();
            $post->publishedUrl = $url;
            $post->errorMessage = null;
            $post->updatedAt = new \DateTimeImmutable();
            $em->flush();
            $this->addFlash('success', sprintf('Beitrag veröffentlicht: %s', $url));
        } catch (\Throwable $e) {
            $post->errorMessage = $e->getMessage();
            $post->updatedAt = new \DateTimeImmutable();
            $em->flush();
            $this->addFlash('error', 'Veröffentlichung fehlgeschlagen: '.$e->getMessage());
        }

        return $this->redirectToRoute('app_marketing_dashboard');
    }

    #[Route('/post/{id}/delete', name: 'app_marketing_post_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function deletePost(MarketingPost $post, Request $request, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('marketing_delete'.$post->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (MarketingPostStatus::Published === $post->status) {
            $this->addFlash('error', 'Veröffentlichte Beiträge können nicht gelöscht werden.');

            return $this->redirectToRoute('app_marketing_dashboard');
        }

        $em->remove($post);
        $em->flush();
        $this->addFlash('success', 'Beitrag gelöscht.');

        return $this->redirectToRoute('app_marketing_dashboard');
    }

    #[Route('/topic/{id}/delete', name: 'app_marketing_topic_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function deleteTopic(MarketingTopic $topic, Request $request, MarketingTopicRepository $topics, EntityManagerInterface $em): Response
    {
        if (!$this->isCsrfTokenValid('marketing_topic_delete'.$topic->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if ($topics->hasPosts($topic)) {
            $this->addFlash('error', 'Zu diesem Themenvorschlag existieren bereits Beiträge.');

            return $this->redirectToRoute('app_marketing_dashboard');
        }

        $em->remove($topic);
        $em->flush();
        $this->addFlash('success', 'Themenvorschlag gelöscht.');

        return $this->redirectToRoute('app_marketing_dashboard');
    }
}
