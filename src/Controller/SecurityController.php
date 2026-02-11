<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        if ($this->getUser()) {
            return $this->redirectToRoute('app_home_redirect');
        }

        // get the login error if there is one
        $error = $authenticationUtils->getLastAuthenticationError();
        // last username entered by the user
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', ['last_username' => $lastUsername, 'error' => $error]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route(path: '/redirect', name: 'app_home_redirect')]
    public function homeRedirect(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Check primary role from entity property
        $role = $user->getRole();
        
        // Add temporary file logging for debugging
        $logMessage = sprintf(
            "[%s] User: %s, Primary Role: %s, All Roles: %s\n",
            date('Y-m-d H:i:s'),
            $user->getEmail(),
            $role,
            implode(', ', $user->getRoles())
        );
        file_put_contents(__DIR__ . '/../../var/debug.log', $logMessage, FILE_APPEND);

        if ($role === 'ROLE_ADMIN') {
            file_put_contents(__DIR__ . '/../../var/debug.log', "Redirecting to admin_dashboard\n", FILE_APPEND);
            return $this->redirectToRoute('admin_dashboard');
        } elseif ($role === 'ROLE_TEACHER') {
            file_put_contents(__DIR__ . '/../../var/debug.log', "Redirecting to app_teacher_dashboard\n", FILE_APPEND);
            return $this->redirectToRoute('app_teacher_dashboard');
        } elseif ($role === 'ROLE_STUDENT') {
            file_put_contents(__DIR__ . '/../../var/debug.log', "Redirecting to app_student_dashboard\n", FILE_APPEND);
            return $this->redirectToRoute('app_student_dashboard');
        }

        file_put_contents(__DIR__ . '/../../var/debug.log', "No valid role found, redirecting to login\n", FILE_APPEND);
        return $this->redirectToRoute('app_login');
    }
}
