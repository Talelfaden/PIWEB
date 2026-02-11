<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StudentController extends AbstractController
{
    #[Route('/student', name: 'app_student_dashboard')]
    public function index(\App\Service\StudyAssistantService $assistant): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        // Debug logging
        $logMessage = sprintf(
            "[STUDENT] User: %s, Primary Role: %s, All Roles: %s\n",
            $user->getEmail(),
            $user->getRole(),
            implode(', ', $user->getRoles())
        );
        file_put_contents(__DIR__ . '/../../var/debug.log', $logMessage, FILE_APPEND);

        // Debug: Check if user has correct role
        if (!in_array('ROLE_STUDENT', $user->getRoles())) {
            file_put_contents(__DIR__ . '/../../var/debug.log', "[STUDENT] User does not have ROLE_STUDENT, redirecting...\n", FILE_APPEND);
            // If user doesn't have student role, redirect based on their actual role
            $role = $user->getRole();
            if ($role === 'ROLE_ADMIN') {
                file_put_contents(__DIR__ . '/../../var/debug.log', "[STUDENT] Redirecting to admin_dashboard\n", FILE_APPEND);
                return $this->redirectToRoute('admin_dashboard');
            } elseif ($role === 'ROLE_TEACHER') {
                file_put_contents(__DIR__ . '/../../var/debug.log', "[STUDENT] Redirecting to app_teacher_dashboard\n", FILE_APPEND);
                return $this->redirectToRoute('app_teacher_dashboard');
            }
            file_put_contents(__DIR__ . '/../../var/debug.log', "[STUDENT] Redirecting to login\n", FILE_APPEND);
            return $this->redirectToRoute('app_login');
        }

        file_put_contents(__DIR__ . '/../../var/debug.log', "[STUDENT] User has correct role, rendering student dashboard\n", FILE_APPEND);
        $lessons = $user->getLessons();

        return $this->render('student/index.html.twig', [
            'lessons' => $lessons,
            'eduFact' => $assistant->getEducationalFact()
        ]);
    }
}
