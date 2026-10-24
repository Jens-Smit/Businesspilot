<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\RegistrationFormType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

final class RegistrationController extends AbstractController
{
    #[Route('/register', name: 'app_register', methods: ['GET', 'POST'])]
    public function register(
        Request $request,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $em,
        #[Autowire('%app.registration_open%')] bool $registrationOpen,
    ): Response {
        // Der Betreiber kann die Registrierung nach dem Erstkontakt schliessen (REGISTRATION_OPEN=0).
        if (!$registrationOpen) {
            $this->addFlash('error', 'Die Registrierung ist deaktiviert.');

            return $this->redirectToRoute('app_login');
        }

        $user = new User();
        $form = $this->createForm(RegistrationFormType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $user->password = $hasher->hashPassword($user, (string) $form->get('plainPassword')->getData());

            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Konto angelegt. Bitte melden Sie sich an.');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/register.html.twig', [
            'form' => $form,
        ]);
    }
}
