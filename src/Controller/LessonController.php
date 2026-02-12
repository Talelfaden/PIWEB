<?php

namespace App\Controller;

use App\Entity\Lesson;
use App\Form\LessonType;
use App\Repository\LessonRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/lesson')]
class LessonController extends AbstractController
{
    #[Route('/', name: 'lesson_index', methods: ['GET'])]
    public function index(Request $request, LessonRepository $lessonRepository, EntityManagerInterface $entityManager, \App\Service\StudyAssistantService $assistant): Response
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('app_login');
        }

        $studentId = $user->getId();

        $filter = $request->query->get('filter', 'all');
        $query = $request->query->get('q');
        $sortBy = $request->query->get('sortBy', 'createdAt');
        $sortOrder = $request->query->get('sortOrder', 'DESC');
        $subject = $request->query->get('subject');
        
        // Fetch lessons based on filter
        if ($filter === 'in_progress') {
            $lessonsData = $lessonRepository->findInProgress($studentId);
        } elseif ($filter === 'mastered') {
            $lessonsData = $lessonRepository->findMastered($studentId);
        } else {
            $lessonsData = $lessonRepository->searchAndSort($studentId, $query, $subject, $sortBy, $sortOrder);
        }

        // Calculate Dashboard Stats
        $prRepo = $entityManager->getRepository(\App\Entity\PerformanceReport::class);
        
        $masteredCount = $prRepo->count([
            'student' => $studentId, 
            'masteryStatus' => 'MASTERED'
        ]);

        // Calculate average score
        $avgScoreResult = $prRepo->createQueryBuilder('pr')
            ->select('AVG(pr.quizScore) as avg_score')
            ->where('pr.student = :studentId')
            ->setParameter('studentId', $studentId)
            ->getQuery()
            ->getSingleScalarResult();
            
        $avgScore = $avgScoreResult ? round((float)$avgScoreResult, 1) : 0;

        return $this->render('lesson/index.html.twig', [
            'lessonsData' => $lessonsData, // Array of ['lesson' => Lesson, 'masteryStatus' => string, 'quizScore' => float]
            'filter' => $filter,
            'stats' => [
                'mastered' => $masteredCount,
                'avgScore' => $avgScore
            ],
            'studyTip' => $assistant->getDailyTip()
        ]);
    }

    #[Route('/new', name: 'lesson_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $lesson = new Lesson();
        $form = $this->createForm(LessonType::class, $lesson);
        $form->handleRequest($request);

        if ($form->isSubmitted()) {
            if ($form->isValid()) {
                // Handle file upload
                $lessonFile = $form->get('lessonFile')->getData();
                
                if ($lessonFile) {
                    // Get file extension from client filename
                    $clientFilename = $lessonFile->getClientOriginalName();
                    $fileExtension = strtolower(pathinfo($clientFilename, PATHINFO_EXTENSION));
                    
                    // Validate file extension
                    $allowedExtensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx'];
                    
                    if (!in_array($fileExtension, $allowedExtensions)) {
                        $this->addFlash('error', 'Invalid file type. Only PDF, DOC, DOCX, PPT, and PPTX files are allowed.');
                        return $this->render('lesson/new.html.twig', [
                            'lesson' => $lesson,
                            'form' => $form,
                        ]);
                    }
                    
                    // Check file size (10MB max)
                    if ($lessonFile->getSize() > 10 * 1024 * 1024) {
                        $this->addFlash('error', 'File size exceeds 10MB limit.');
                        return $this->render('lesson/new.html.twig', [
                            'lesson' => $lesson,
                            'form' => $form,
                        ]);
                    }
                    
                    $originalFilename = pathinfo($clientFilename, PATHINFO_FILENAME);
                    // Simple filename sanitization without intl extension
                    $safeFilename = preg_replace('/[^a-z0-9_-]/i', '', $originalFilename);
                    $safeFilename = strtolower($safeFilename);
                    if (empty($safeFilename)) {
                        $safeFilename = 'lesson';
                    }
                    $newFilename = $safeFilename.'-'.uniqid().'.'.$fileExtension;

                    try {
                        $lessonFile->move(
                            $this->getParameter('kernel.project_dir').'/public/uploads/lessons',
                            $newFilename
                        );
                        $lesson->setFilePath('uploads/lessons/'.$newFilename);
                    } catch (\Exception $e) {
                        $this->addFlash('error', 'Failed to upload file: '.$e->getMessage());
                        return $this->render('lesson/new.html.twig', [
                            'lesson' => $lesson,
                            'form' => $form,
                        ]);
                    }
                }

                $lesson->setCreatedBy($this->getUser());

                $entityManager->persist($lesson);
                $entityManager->flush();

                $this->addFlash('success', '✅ Lesson created successfully! Your lesson is now available to students.');

                return $this->redirectToRoute('lesson_index');
            } else {
                // Form has errors - show them
                foreach ($form->getErrors(true) as $error) {
                    $this->addFlash('error', $error->getMessage());
                }
            }
        }

        return $this->render('lesson/new.html.twig', [
            'lesson' => $lesson,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'lesson_show', methods: ['GET'])]
    public function show(Lesson $lesson): Response
    {
        return $this->render('lesson/show.html.twig', [
            'lesson' => $lesson,
        ]);
    }

    #[Route('/{id}/edit', name: 'lesson_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Lesson $lesson, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(LessonType::class, $lesson);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle file upload
            $lessonFile = $form->get('lessonFile')->getData();
            
            if ($lessonFile) {
                // Get file extension from client filename
                $clientFilename = $lessonFile->getClientOriginalName();
                $fileExtension = strtolower(pathinfo($clientFilename, PATHINFO_EXTENSION));
                
                // Validate file extension
                $allowedExtensions = ['pdf', 'doc', 'docx', 'ppt', 'pptx'];
                
                if (!in_array($fileExtension, $allowedExtensions)) {
                    $this->addFlash('error', 'Invalid file type. Only PDF, DOC, DOCX, PPT, and PPTX files are allowed.');
                    return $this->render('lesson/edit.html.twig', [
                        'lesson' => $lesson,
                        'form' => $form,
                    ]);
                }
                
                // Check file size (10MB max)
                if ($lessonFile->getSize() > 10 * 1024 * 1024) {
                    $this->addFlash('error', 'File size exceeds 10MB limit.');
                    return $this->render('lesson/edit.html.twig', [
                        'lesson' => $lesson,
                        'form' => $form,
                    ]);
                }
                
                // Delete old file if exists
                if ($lesson->getFilePath()) {
                    $oldFilePath = $this->getParameter('kernel.project_dir').'/public/'.$lesson->getFilePath();
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }

                $originalFilename = pathinfo($clientFilename, PATHINFO_FILENAME);
                // Simple filename sanitization without intl extension
                $safeFilename = preg_replace('/[^a-z0-9_-]/i', '', $originalFilename);
                $safeFilename = strtolower($safeFilename);
                if (empty($safeFilename)) {
                    $safeFilename = 'lesson';
                }
                $newFilename = $safeFilename.'-'.uniqid().'.'.$fileExtension;

                try {
                    $lessonFile->move(
                        $this->getParameter('kernel.project_dir').'/public/uploads/lessons',
                        $newFilename
                    );
                    $lesson->setFilePath('uploads/lessons/'.$newFilename);
                } catch (\Exception $e) {
                    $this->addFlash('error', 'Failed to upload file: '.$e->getMessage());
                }
            }

            $entityManager->flush();

            $this->addFlash('success', 'Lesson updated successfully.');

            return $this->redirectToRoute('lesson_index');
        }

        return $this->render('lesson/edit.html.twig', [
            'lesson' => $lesson,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'lesson_delete', methods: ['POST'])]
    public function delete(Request $request, Lesson $lesson, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$lesson->getId(), (string) $request->request->get('_token'))) {
            $entityManager->remove($lesson);
            $entityManager->flush();
            $this->addFlash('success', 'Lesson deleted successfully.');
        }

        return $this->redirectToRoute('lesson_index');
    }
}

