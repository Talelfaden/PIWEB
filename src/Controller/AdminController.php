<?php

namespace App\Controller;

use App\Entity\StudentProfile;
use App\Entity\TeacherProfile;
use App\Entity\User;
use App\Entity\Lesson;
use App\Entity\Quiz;
use App\Entity\Question;
use App\Form\UserType;
use App\Form\QuizType;
use App\Form\QuestionType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Common\Collections\ArrayCollection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('/', name: 'admin_dashboard')]
    public function index(UserRepository $userRepository, EntityManagerInterface $entityManager): Response
    {
        // Global Stats
        $totalUsers = $userRepository->count([]);
        $studentsCount = $userRepository->count(['role' => 'ROLE_STUDENT']);
        $teachersCount = $userRepository->count(['role' => 'ROLE_TEACHER']);
        
        $lessonRepo = $entityManager->getRepository(\App\Entity\Lesson::class);
        $quizRepo = $entityManager->getRepository(\App\Entity\Quiz::class);
        $reportRepo = $entityManager->getRepository(\App\Entity\PerformanceReport::class);
        $commentRepo = $entityManager->getRepository(\App\Entity\TeacherComment::class);

        $totalLessons = $lessonRepo->count([]);
        $totalQuizzes = $quizRepo->count([]);
        
        // Calculate Average Platform Score
        $avgScoreResult = $reportRepo->createQueryBuilder('pr')
            ->select('AVG(pr.quizScore) as avg_score')
            ->getQuery()
            ->getSingleScalarResult();
        $avgScore = $avgScoreResult ? round((float)$avgScoreResult, 1) : 0;

        // Recent Activity Data
        $recentUsers = $userRepository->findBy([], ['id' => 'DESC'], 5);
        $recentLessons = $lessonRepo->findBy([], ['id' => 'DESC'], 3);
        $latestComments = $commentRepo->findBy([], ['id' => 'DESC'], 3);
        
        return $this->render('admin/index.html.twig', [
            'stats' => [
                'users' => $totalUsers,
                'students' => $studentsCount,
                'teachers' => $teachersCount,
                'lessons' => $totalLessons,
                'quizzes' => $totalQuizzes,
                'avgScore' => $avgScore,
            ],
            'recentUsers' => $recentUsers,
            'recentLessons' => $recentLessons,
            'latestComments' => $latestComments,
        ]);
    }

    #[Route('/test', name: 'admin_test')]
    public function test(): Response
    {
        return new Response('Admin controller is working!');
    }

    #[Route('/quizzes', name: 'admin_quizzes', methods: ['GET'])]
    public function quizzes(EntityManagerInterface $entityManager): Response
    {
        $quizzes = $entityManager->getRepository(Quiz::class)->findBy([], ['id' => 'DESC']);
        
        return $this->render('admin/quizzes.html.twig', [
            'quizzes' => $quizzes,
        ]);
    }

    #[Route('/quizzes/{id}', name: 'admin_quiz_show', methods: ['GET'])]
    public function quizShow(Quiz $quiz): Response
    {
        return $this->render('admin/quiz_show.html.twig', [
            'quiz' => $quiz,
            'questions' => $quiz->getQuestions(),
        ]);
    }

    #[Route('/quiz/new/{lesson_id}', name: 'admin_quiz_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_TEACHER')]
    public function newQuiz(Request $request, EntityManagerInterface $entityManager, int $lesson_id): Response
    {
        $lesson = $entityManager->getRepository(Lesson::class)->find($lesson_id);
        if (!$lesson) {
            $this->addFlash('error', 'Lesson not found');
            return $this->redirectToRoute('lesson_index');
        }

        $quiz = new Quiz();
        $quiz->setLesson($lesson);
        $quiz->setDifficulty(1);

        $form = $this->createForm(QuizType::class, $quiz);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($quiz);
            $entityManager->flush();

            $this->addFlash('success', 'Quiz created successfully!');
            return $this->redirectToRoute('admin_quiz_show', ['id' => $quiz->getId()]);
        }

        return $this->render('admin/quiz_new.html.twig', [
            'quiz' => $quiz,
            'form' => $form,
            'lesson' => $lesson
        ]);
    }

    #[Route('/quiz/{id}/question/new', name: 'admin_question_new', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_TEACHER')]
    public function newQuestion(Request $request, Quiz $quiz, EntityManagerInterface $entityManager): Response
    {
        $question = new Question();
        $question->setQuiz($quiz);

        $form = $this->createForm(QuestionType::class, $question);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($question);
            $entityManager->flush();

            $this->addFlash('success', 'Question added successfully!');
            return $this->redirectToRoute('admin_quiz_show', ['id' => $quiz->getId()]);
        }

        return $this->render('admin/question_new.html.twig', [
            'question' => $question,
            'form' => $form,
            'quiz' => $quiz
        ]);
    }

    #[Route('/groups', name: 'admin_groups')]
    public function groups(EntityManagerInterface $entityManager): Response
    {
        $groups = $entityManager->getRepository(\App\Entity\Group::class)->findAll();
        
        return $this->render('admin/groups.html.twig', [
            'groups' => $groups,
        ]);
    }

    #[Route('/users', name: 'admin_users')]
    public function users(Request $request, UserRepository $userRepository): Response
    {
        $term = $request->query->get('q');
        $role = $request->query->get('role');

        return $this->render('admin/users.html.twig', [
            'users' => $userRepository->searchByTermAndRole($term, $role),
        ]);
    }

    #[Route('/lessons', name: 'admin_lessons')]
    public function lessons(EntityManagerInterface $entityManager): Response
    {
        $lessons = $entityManager->getRepository(\App\Entity\Lesson::class)->findAll();
        
        return $this->render('admin/lessons.html.twig', [
            'lessons' => $lessons,
        ]);
    }

    #[Route('/reports', name: 'admin_reports')]
    public function reports(EntityManagerInterface $entityManager): Response
    {
        $reports = $entityManager->getRepository(\App\Entity\PerformanceReport::class)->findAll();
        return $this->render('admin/reports.html.twig', [
            'reports' => $reports,
        ]);
    }

    #[Route('/comments', name: 'admin_comments')]
    public function comments(EntityManagerInterface $entityManager): Response
    {
        $comments = $entityManager->getRepository(\App\Entity\TeacherComment::class)->findAll();
        return $this->render('admin/comments.html.twig', [
            'comments' => $comments,
        ]);
    }
}
