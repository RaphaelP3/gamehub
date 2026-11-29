<?php

namespace App\Controller;

use App\Service\RegistrationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RegistrationController extends AbstractController
{
    #[Route('/registration', name: 'app_registration', methods: ['GET', 'POST'])]
    public function register(Request $request, RegistrationService $registrationService): Response
    {
        if ($request->isMethod('POST')) {
            //Vérifier le token csrf
            if (!$this->isCsrfTokenValid('register', (string) $request->request->get('_csrf_token'))) {
                throw $this->createAccessDeniedException('Token CSRF invalide');
            }

            $lastName = trim((string) $request->request->get('lastName'));
            $firstName = trim((string) $request->request->get('firstName'));
            $email = trim((string) $request->request->get('email'));
            $password = (string) $request->request->get('password'); // pas de trim sur le mot de passe

            //Vérifier les champs
            if ($email === '' || $password === '' || $lastName === '' || $firstName === '') {
                $this->addFlash('error', 'Tous les champs sont obligatoires.');
                return $this->redirectToRoute('app_registration');
            }

            //Créer le compte via le service
            if (!$registrationService->registerUser($lastName, $firstName, $email, $password)) {
                $this->addFlash('error', 'Cette adresse email est déjà utilisée.');
                return $this->redirectToRoute('app_registration');
            }

            $this->addFlash('success', 'Votre compte a été créé !');

            return $this->redirectToRoute('app_login');
        }

        return $this->render('registration/registration.html.twig');
    }
}