<?php

namespace App\Controller;

use App\Entity\User;
use App\Service\RegisterService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class RegisterController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function register(Request $request, RegisterService $registerService): Response
    {
        // vérif méthod
        if ($request->isMethod('POST')) {
            // réccup les infos du form
            $firstName = trim($request->get('firstname'));
            $lastName = trim($request->get('lastname'));
            $email = trim($request->get('email'));
            $password = $request->get('password');

            // verif token CSRF
            if (!$this->isCsrfTokenValid(
                'register',
                $request->request->get('_csrf_token')
            )) {
                throw $this->createAccessDeniedException('Invalid CSRF token.');
            }

            // verif des champs
            if ($firstName === '' || $lastName === '' || $email === '' || $password === '') {
                $this->addFlash('error', 'All fields are mandatory.');
                return $this->redirectToRoute('app_register');
            }

            if (!is_string($password) || !preg_match(
                User::PASSWORD_PATTERN,
                $password
            )) {
                $this->addFlash(
                    'error',
                    'The password must contain at least 12 characters, one lowercase letter, one uppercase letter, one digit and one special character.'
                );
                return $this->redirectToRoute('app_register');
            }

            $successfulRegister = $registerService->RegisterUser(
                $firstName, $lastName, $email, $password
            );

            if (!$successfulRegister) {
                $this->addFlash('error', 'An account already exists with this email address.');
                return $this->redirectToRoute('app_register');
            }

            $this->addFlash('success', 'Successful register. Confirm your account through le link sent to your email address.');
            return $this->redirectToRoute('app_login');
        }
        return $this->render('register/index.html.twig');
    }
}
