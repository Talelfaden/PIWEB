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

        $lessons = $user->getLessons();

        return $this->render('student/index.html.twig', [
            'lessons' => $lessons,
            'eduFact' => $assistant->getEducationalFact()
        ]);
    }
}
