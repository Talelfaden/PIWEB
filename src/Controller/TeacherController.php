<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class TeacherController extends AbstractController
{
    #[Route('/teacher', name: 'app_teacher_dashboard')]
    public function index(): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Debug logging
        $logMessage = sprintf(
            "[TEACHER] User: %s, Primary Role: %s, All Roles: %s\n",
            $user->getEmail(),
            $user->getRole(),
            implode(', ', $user->getRoles())
        );
        file_put_contents(__DIR__ . '/../../var/debug.log', $logMessage, FILE_APPEND);

        // Debug: Check if user has correct role
        if (!in_array('ROLE_TEACHER', $user->getRoles())) {
            file_put_contents(__DIR__ . '/../../var/debug.log', "[TEACHER] User does not have ROLE_TEACHER, redirecting...\n", FILE_APPEND);
            // If user doesn't have teacher role, redirect based on their actual role
            $role = $user->getRole();
            if ($role === 'ROLE_ADMIN') {
                file_put_contents(__DIR__ . '/../../var/debug.log', "[TEACHER] Redirecting to admin_dashboard\n", FILE_APPEND);
                return $this->redirectToRoute('admin_dashboard');
            } elseif ($role === 'ROLE_STUDENT') {
                file_put_contents(__DIR__ . '/../../var/debug.log', "[TEACHER] Redirecting to app_student_dashboard\n", FILE_APPEND);
                return $this->redirectToRoute('app_student_dashboard');
            }
            file_put_contents(__DIR__ . '/../../var/debug.log', "[TEACHER] Redirecting to login\n", FILE_APPEND);
            return $this->redirectToRoute('app_login');
        }

        file_put_contents(__DIR__ . '/../../var/debug.log', "[TEACHER] User has correct role, rendering teacher dashboard\n", FILE_APPEND);
        return $this->render('teacher/index.html.twig');
    }
}
