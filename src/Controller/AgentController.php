<?php

namespace App\Controller;

use App\Repository\AgentProfileRepository;
use App\Service\Agent\AgentRegistry;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Agentenverwaltung: Uebersicht der Registry-Profile mit Versionen und
 * Aktivierungszustand. Modelle/Provider/Tools kommen ausschliesslich aus
 * der fixen Service-Konfiguration (Allowlist); hier wird nur verwaltet,
 * welche Agenten im Meeting-Team verfuegbar sind.
 */
final class AgentController extends AbstractController
{
    public function __construct(
        private readonly AgentRegistry $registry,
        private readonly AgentProfileRepository $profiles,
        private readonly EntityManagerInterface $em,
    ) {
    }

    #[Route('/agents', name: 'app_agent_index', methods: ['GET'])]
    public function index(): Response
    {
        $this->registry->ensureDefaults();

        return $this->render('agent/index.html.twig', [
            'profiles' => $this->profiles->findBy([], ['agentKey' => 'ASC']),
            'allowed' => $this->registry->allowedAgentKeys(),
        ]);
    }

    #[Route('/agents/{key}/toggle', name: 'app_agent_toggle', methods: ['POST'])]
    public function toggle(Request $request, string $key): Response
    {
        $profile = $this->profiles->findOneBy(['agentKey' => $key]);
        if (null === $profile) {
            throw new NotFoundHttpException('Agent nicht gefunden.');
        }

        if (!$this->isCsrfTokenValid('agent_toggle', (string) $request->request->get('_token'))) {
            $this->addFlash('error', 'Ungültiges Formular-Token.');

            return $this->redirectToRoute('app_agent_index');
        }

        $profile->enabled = !$profile->enabled;
        $this->em->flush();
        $this->addFlash('success', sprintf('%s %s.', $profile->name, $profile->enabled ? 'aktiviert' : 'deaktiviert'));

        return $this->redirectToRoute('app_agent_index');
    }
}
