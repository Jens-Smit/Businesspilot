<?php

namespace App\Controller;

use App\Entity\EmailTemplate;
use App\Form\EmailTemplateType;
use App\Repository\EmailTemplateRepository;
use App\Service\Stats\CampaignStats;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/templates')]
final class TemplateController extends AbstractController
{
    #[Route('', name: 'app_template_index', methods: ['GET'])]
    public function index(EmailTemplateRepository $repo, CampaignStats $stats): Response
    {
        return $this->render('template/index.html.twig', [
            'templates' => $repo->findBy([], ['type' => 'ASC', 'id' => 'ASC']),
            'stats' => $stats->variantStats(),
        ]);
    }

    #[Route('/new', name: 'app_template_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $template = new EmailTemplate();

        return $this->handle($template, $request, $em, 'Neue Vorlage');
    }

    #[Route('/{id}/edit', name: 'app_template_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(EmailTemplate $template, Request $request, EntityManagerInterface $em): Response
    {
        return $this->handle($template, $request, $em, 'Vorlage bearbeiten');
    }

    #[Route('/{id}/delete', name: 'app_template_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(EmailTemplate $template, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$template->id, (string) $request->request->get('_token'))) {
            $em->remove($template);
            $em->flush();
            $this->addFlash('success', 'Vorlage gelöscht.');
        }

        return $this->redirectToRoute('app_template_index');
    }

    private function handle(EmailTemplate $template, Request $request, EntityManagerInterface $em, string $title): Response
    {
        $form = $this->createForm(EmailTemplateType::class, $template);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($template);
            try {
                $em->flush();
                $this->addFlash('success', 'Vorlage gespeichert.');

                return $this->redirectToRoute('app_template_index');
            } catch (\Doctrine\DBAL\Exception\UniqueConstraintViolationException) {
                $form->get('name')->addError(new \Symfony\Component\Form\FormError('Dieser Name existiert bereits.'));
            }
        }

        return $this->render('template/form.html.twig', ['form' => $form, 'title' => $title]);
    }
}
