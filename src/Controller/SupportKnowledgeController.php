<?php

namespace App\Controller;

use App\Entity\SupportKnowledge;
use App\Form\SupportKnowledgeType;
use App\Repository\SupportKnowledgeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/support/knowledge')]
final class SupportKnowledgeController extends AbstractController
{
    #[Route('', name: 'app_support_knowledge_index', methods: ['GET'])]
    public function index(SupportKnowledgeRepository $repo): Response
    {
        return $this->render('support/knowledge/index.html.twig', [
            'entries' => $repo->findBy([], ['pinned' => 'DESC', 'title' => 'ASC']),
        ]);
    }

    #[Route('/new', name: 'app_support_knowledge_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        return $this->handle(new SupportKnowledge(), $request, $em, 'Neuer Wissenseintrag');
    }

    #[Route('/{id}/edit', name: 'app_support_knowledge_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(SupportKnowledge $entry, Request $request, EntityManagerInterface $em): Response
    {
        return $this->handle($entry, $request, $em, 'Wissenseintrag bearbeiten');
    }

    #[Route('/{id}/delete', name: 'app_support_knowledge_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(SupportKnowledge $entry, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$entry->id, (string) $request->request->get('_token'))) {
            $em->remove($entry);
            $em->flush();
            $this->addFlash('success', 'Eintrag gelöscht.');
        }

        return $this->redirectToRoute('app_support_knowledge_index');
    }

    private function handle(SupportKnowledge $entry, Request $request, EntityManagerInterface $em, string $title): Response
    {
        $form = $this->createForm(SupportKnowledgeType::class, $entry);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entry->category = '' === trim((string) $entry->category) ? null : trim((string) $entry->category);
            $entry->updatedAt = new \DateTimeImmutable();
            $em->persist($entry);
            $em->flush();
            $this->addFlash('success', 'Gespeichert.');

            return $this->redirectToRoute('app_support_knowledge_index');
        }

        return $this->render('support/knowledge/form.html.twig', ['form' => $form, 'title' => $title]);
    }
}
