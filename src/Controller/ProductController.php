<?php

namespace App\Controller;

use App\Entity\ProductKnowledge;
use App\Form\ProductKnowledgeType;
use App\Repository\ProductKnowledgeRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/product')]
final class ProductController extends AbstractController
{
    #[Route('', name: 'app_product_index', methods: ['GET'])]
    public function index(ProductKnowledgeRepository $repo): Response
    {
        return $this->render('product/index.html.twig', ['entries' => $repo->findBy([], ['pinned' => 'DESC', 'title' => 'ASC'])]);
    }

    #[Route('/new', name: 'app_product_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        return $this->handle(new ProductKnowledge(), $request, $em, 'Neuer Wissenseintrag');
    }

    #[Route('/{id}/edit', name: 'app_product_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(ProductKnowledge $entry, Request $request, EntityManagerInterface $em): Response
    {
        return $this->handle($entry, $request, $em, 'Wissenseintrag bearbeiten');
    }

    #[Route('/{id}/delete', name: 'app_product_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(ProductKnowledge $entry, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$entry->id, (string) $request->request->get('_token'))) {
            $em->remove($entry);
            $em->flush();
            $this->addFlash('success', 'Eintrag gelöscht.');
        }

        return $this->redirectToRoute('app_product_index');
    }

    private function handle(ProductKnowledge $entry, Request $request, EntityManagerInterface $em, string $title): Response
    {
        $form = $this->createForm(ProductKnowledgeType::class, $entry);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entry->updatedAt = new \DateTimeImmutable();
            $em->persist($entry);
            $em->flush();
            $this->addFlash('success', 'Gespeichert.');

            return $this->redirectToRoute('app_product_index');
        }

        return $this->render('product/form.html.twig', ['form' => $form, 'title' => $title]);
    }
}
