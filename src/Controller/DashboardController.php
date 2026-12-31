<?php

namespace App\Controller;

use App\Entity\AiInsight;
use App\Enum\LeadStatus;
use App\Enum\MailType;
use App\Repository\AgentProfileRepository;
use App\Repository\AiInsightRepository;
use App\Repository\CustomerRepository;
use App\Repository\EmailMessageRepository;
use App\Repository\MeetingRepository;
use App\Service\Ai\InsightService;
use App\Service\Stats\CampaignStats;
use App\Service\Workflow\DailyPreparation;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_dashboard', methods: ['GET'])]
    public function index(
        CustomerRepository $customers,
        EmailMessageRepository $mails,
        CampaignStats $stats,
        AiInsightRepository $insights,
        MeetingRepository $meetings,
        AgentProfileRepository $agents,
    ): Response {
        $byStatus = $customers->countByStatus();

        return $this->render('dashboard/index.html.twig', [
            'statuses' => LeadStatus::cases(),
            'byStatus' => $byStatus,
            'total' => array_sum($byStatus),
            'unread' => $mails->countUnread(),
            'draftsAcquisition' => $mails->countDrafts(MailType::Acquisition),
            'draftsFollowUp' => $mails->countDrafts(MailType::FollowUp),
            'draftsReply' => $mails->countDrafts(MailType::Reply),
            'sentWeek' => $mails->countSentSince(new \DateTimeImmutable('-7 days')),
            'latestInbound' => $mails->findLatestInbound(6),
            'hotLeads' => $customers->findBy(['status' => LeadStatus::Interested], ['leadScore' => 'DESC'], 6),
            'overview' => $stats->overview(),
            'variants' => $stats->variantStats(),
            'insight' => $insights->findActive(),
            'meetingCount' => $meetings->count([]),
            'agentCount' => $agents->count([]),
            'recentMeetings' => $meetings->findBy([], ['createdAt' => 'DESC'], 5),
            'agents' => $agents->findBy(['enabled' => true], ['name' => 'ASC']),
        ]);
    }

    #[Route('/dashboard/prepare', name: 'app_dashboard_prepare', methods: ['POST'])]
    public function prepare(\Symfony\Component\HttpFoundation\Request $request, DailyPreparation $preparation): Response
    {
        if (!$this->isCsrfTokenValid('prepare', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        set_time_limit(0);
        $r = $preparation->run();

        $this->addFlash('success', \sprintf('%d Akquise- und %d Nachfass-Entwürfe vorbereitet. Bitte unter „Entwürfe“ prüfen und senden.', $r['acquisition'], $r['followups']));
        foreach (\array_slice($r['errors'], 0, 3) as $err) {
            $this->addFlash('error', $err);
        }

        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/dashboard/optimize', name: 'app_dashboard_optimize', methods: ['POST'])]
    public function optimize(\Symfony\Component\HttpFoundation\Request $request, InsightService $insights): Response
    {
        if (!$this->isCsrfTokenValid('optimize', (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        try {
            $insight = $insights->run();
            $insight
                ? $this->addFlash('success', 'Neue KI-Auswertung erstellt.')
                : $this->addFlash('info', 'Für eine Auswertung werden mindestens 10 gesendete Mails benötigt.');
        } catch (\Throwable $e) {
            $this->addFlash('error', $e->getMessage());
        }

        return $this->redirectToRoute('app_dashboard');
    }

    #[Route('/insight/{id}/adopt', name: 'app_insight_adopt', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function adopt(AiInsight $insight, \Symfony\Component\HttpFoundation\Request $request, InsightService $insights): Response
    {
        if (!$this->isCsrfTokenValid('adopt'.$insight->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        $template = $insights->adoptSuggestion($insight);
        $template
            ? $this->addFlash('success', \sprintf('Vorlage „%s“ übernommen und aktiviert. Sie wird nun automatisch getestet.', $template->name))
            : $this->addFlash('info', 'Der Vorschlag wurde bereits übernommen.');

        return $this->redirectToRoute('app_template_index');
    }
}
