<?php

namespace App\Controller;

use App\Entity\Customer;
use App\Enum\LeadStatus;
use App\Enum\MailType;
use App\Form\CsvImportType;
use App\Form\CustomerType;
use App\Repository\CustomerRepository;
use App\Service\Ai\CompanyResearcher;
use App\Service\Ai\EmailGenerator;
use App\Service\Import\CustomerCsvImporter;
use App\Service\Lead\LeadScorer;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/customers')]
final class CustomerController extends AbstractController
{
    #[Route('', name: 'app_customer_index', methods: ['GET'])]
    public function index(Request $request, CustomerRepository $repo): Response
    {
        $q = $request->query->get('q');
        $status = LeadStatus::tryFrom((string) $request->query->get('status'));
        $sort = (string) $request->query->get('sort', 'createdAt');
        $dir = (string) $request->query->get('dir', 'DESC');

        return $this->render('customer/index.html.twig', [
            'customers' => $repo->search($q, $status, $sort, $dir),
            'q' => $q,
            'status' => $status?->value,
            'sort' => $sort,
            'dir' => strtoupper($dir),
            'statuses' => LeadStatus::cases(),
        ]);
    }

    #[Route('/new', name: 'app_customer_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $em, LeadScorer $scorer): Response
    {
        $customer = new Customer();
        $form = $this->createForm(CustomerType::class, $customer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            if (0 === $customer->leadScore) {
                $scorer->apply($customer);
            }
            $em->persist($customer);
            $em->flush();
            $this->addFlash('success', 'Kunde angelegt.');

            return $this->redirectToRoute('app_customer_show', ['id' => $customer->id]);
        }

        return $this->render('customer/form.html.twig', ['form' => $form, 'customer' => $customer, 'title' => 'Neuer Kunde']);
    }

    #[Route('/import', name: 'app_customer_import', methods: ['GET', 'POST'])]
    public function import(Request $request, CustomerCsvImporter $importer): Response
    {
        $form = $this->createForm(CsvImportType::class);
        $form->handleRequest($request);
        $result = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('file')->getData();
            $result = $importer->import($file->getPathname(), (bool) $form->get('updateExisting')->getData());
            $this->addFlash('success', \sprintf('Import abgeschlossen: %d neu, %d aktualisiert, %d übersprungen.', $result['created'], $result['updated'], $result['skipped']));
        }

        return $this->render('customer/import.html.twig', ['form' => $form, 'result' => $result]);
    }

    #[Route('/import/sample', name: 'app_customer_import_sample', methods: ['GET'])]
    public function sample(): Response
    {
        return new Response(CustomerCsvImporter::sampleCsv(), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="kunden_beispiel.csv"',
        ]);
    }

    #[Route('/{id}', name: 'app_customer_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Customer $customer): Response
    {
        return $this->render('customer/show.html.twig', ['customer' => $customer, 'statuses' => LeadStatus::cases()]);
    }

    #[Route('/{id}/edit', name: 'app_customer_edit', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function edit(Customer $customer, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(CustomerType::class, $customer);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Änderungen gespeichert.');

            return $this->redirectToRoute('app_customer_show', ['id' => $customer->id]);
        }

        return $this->render('customer/form.html.twig', ['form' => $form, 'customer' => $customer, 'title' => 'Kunde bearbeiten']);
    }

    #[Route('/{id}/delete', name: 'app_customer_delete', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function delete(Customer $customer, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$customer->id, (string) $request->request->get('_token'))) {
            $em->remove($customer);
            $em->flush();
            $this->addFlash('success', 'Kunde samt E-Mail-Verlauf gelöscht.');
        }

        return $this->redirectToRoute('app_customer_index');
    }

    #[Route('/{id}/status', name: 'app_customer_status', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function status(Customer $customer, Request $request, EntityManagerInterface $em, LeadScorer $scorer): Response
    {
        if ($this->isCsrfTokenValid('status'.$customer->id, (string) $request->request->get('_token'))) {
            $status = LeadStatus::tryFrom((string) $request->request->get('status'));
            if ($status) {
                $customer->status = $status;
                $scorer->apply($customer);
                $em->flush();
                $this->addFlash('success', 'Status auf „'.$status->label().'“ gesetzt.');
            }
        }

        return $this->redirectToRoute('app_customer_show', ['id' => $customer->id]);
    }

    #[Route('/{id}/research', name: 'app_customer_research', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function research(Customer $customer, Request $request, EntityManagerInterface $em, CompanyResearcher $researcher): Response
    {
        if (!$this->isCsrfTokenValid('research'.$customer->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        try {
            set_time_limit(180);
            $updated = $researcher->researchAndFill($customer);
            $em->flush();
            if ($updated) {
                $this->addFlash('success', 'Recherche abgeschlossen – aktualisiert: '.implode(', ', $updated).'. Lead-Score neu berechnet: '.$customer->leadScore);
            } elseif ($researcher->hasGaps($customer)) {
                $this->addFlash('warning', 'Die KI konnte die offenen Felder nicht verlässlich recherchieren. Bitte manuell ergänzen (z. B. über die Website des Betriebs).');
            } else {
                $this->addFlash('success', 'Keine offenen Felder gefunden – alle Daten sind bereits vollständig.');
            }
        } catch (\Throwable $e) {
            $this->addFlash('error', 'Recherche fehlgeschlagen: '.$e->getMessage());
        }
        return $this->redirectToRoute('app_customer_show', ['id' => $customer->id]);
    }

    #[Route('/{id}/rescore', name: 'app_customer_rescore', requirements: ['id' => '\d+'], methods: ['POST'])]
    public function rescore(Customer $customer, Request $request, EntityManagerInterface $em, LeadScorer $scorer): Response
    {
        if ($this->isCsrfTokenValid('rescore'.$customer->id, (string) $request->request->get('_token'))) {
            $scorer->apply($customer);
            $em->flush();
            $this->addFlash('success', 'Lead-Bewertung neu berechnet: '.$customer->leadScore);
        }

        return $this->redirectToRoute('app_customer_show', ['id' => $customer->id]);
    }

    #[Route('/{id}/draft/{type}', name: 'app_customer_draft', requirements: ['id' => '\d+', 'type' => 'acquisition|followup'], methods: ['POST'])]
    public function draft(Customer $customer, string $type, Request $request, EntityManagerInterface $em, EmailGenerator $generator): Response
    {
        if (!$this->isCsrfTokenValid('draft'.$customer->id, (string) $request->request->get('_token'))) {
            throw $this->createAccessDeniedException();
        }
        if (!$customer->contactEmail || $customer->optOut) {
            $this->addFlash('error', 'Für diesen Kunden fehlt die E-Mail-Adresse oder er hat einen Opt-out.');

            return $this->redirectToRoute('app_customer_show', ['id' => $customer->id]);
        }

        try {
            set_time_limit(120);
            $draft = MailType::Acquisition->value === $type
                ? $generator->generateAcquisition($customer)
                : $generator->generateFollowUp($customer);
            $em->persist($draft);
            $em->flush();
            $this->addFlash('success', 'KI-Entwurf erstellt. Bitte prüfen und ggf. anpassen.');

            return $this->redirectToRoute('app_mail_edit', ['id' => $draft->id]);
        } catch (\Throwable $e) {
            $this->addFlash('error', $e->getMessage());

            return $this->redirectToRoute('app_customer_show', ['id' => $customer->id]);
        }
    }
}
