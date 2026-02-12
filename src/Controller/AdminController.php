<?php

namespace App\Controller;

use App\Entity\StudentProfile;
use App\Entity\TeacherProfile;
use App\Entity\User;
use App\Form\UserType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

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
            'recent' => [
                'users' => $recentUsers,
                'lessons' => $recentLessons,
                'comments' => $latestComments,
            ]
        ]);
    }

    #[Route('/users', name: 'admin_users')]
    public function users(Request $request, UserRepository $userRepository): Response
    {
        $term = $request->query->get('q');
        $role = $request->query->get('role');

        return $this->render('admin/users.html.twig', [
            'users' => $userRepository->searchByTermAndRole($term, $role),
            'currentTerm' => $term,
            'currentRole' => $role,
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

    #[Route('/groups/new', name: 'admin_group_new', methods: ['GET', 'POST'])]
    public function createGroup(Request $request, EntityManagerInterface $entityManager): Response
    {
        $group = new \App\Entity\Group();
        $form = $this->createForm(\App\Form\GroupType::class, $group);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $entityManager->persist($group);
                $entityManager->flush();
                $this->addFlash('success', 'Group created successfully');
                return $this->redirectToRoute('admin_groups');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Error creating group: ' . $e->getMessage());
            }
        }

        return $this->render('admin/group_form.html.twig', [
            'group' => $group,
            'form' => $form,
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

    #[Route('/quizzes', name: 'admin_quizzes')]
    public function quizzes(EntityManagerInterface $entityManager): Response
    {
        $quizzes = $entityManager->getRepository(\App\Entity\Quiz::class)->findAll();
        return $this->render('admin/quizzes.html.twig', [
            'quizzes' => $quizzes,
        ]);
    }

    #[Route('/quizzes/{id}', name: 'admin_quiz_show', methods: ['GET'])]
    public function quizShow(\App\Entity\Quiz $quiz): Response
    {
        return $this->render('admin/quiz_show.html.twig', [
            'quiz' => $quiz,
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

    #[Route('/users/new', name: 'admin_user_new', methods: ['GET', 'POST'])]
    public function createUser(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = new User();
        $form = $this->createForm(UserType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Handle Password
            $plainPassword = $form->get('plainPassword')->getData();
            if ($plainPassword) {
                 $hashedPassword = $passwordHasher->hashPassword($user, $plainPassword);
                 $user->setPassword($hashedPassword);
            } else {
                 $this->addFlash('error', 'Password is required for new users');
                 return $this->render('admin/user_form.html.twig', [
                    'user' => $user,
                    'form' => $form,
                    'title' => 'Create New User'
                ]);
            }

            // Handle Profile Creation based on Role
            if ($user->getRole() === 'ROLE_STUDENT') {
                $studentProfile = new StudentProfile();
                $studentProfile->setUser($user);
                $entityManager->persist($studentProfile);
            } elseif ($user->getRole() === 'ROLE_TEACHER') {
                $teacherProfile = new TeacherProfile();
                $teacherProfile->setUser($user);
                $teacherProfile->setCreatedAt(new \DateTime());
                $entityManager->persist($teacherProfile);
            }

            try {
                $entityManager->persist($user);
                $entityManager->flush();
                $this->addFlash('success', 'User ' . $user->getName() . ' created successfully');
                return $this->redirectToRoute('admin_users');
            } catch (\Exception $e) {
                $this->addFlash('error', 'Database error: ' . $e->getMessage());
            }
        }

        return $this->render('admin/user_form.html.twig', [
            'user' => $user,
            'form' => $form,
            'title' => 'Create New User'
        ]);
    }

    #[Route('/users/{id}/delete', name: 'admin_user_delete', methods: ['POST'])]
    public function deleteUser(Request $request, User $user, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$user->getId(), $request->request->get('_token'))) {
            $entityManager->remove($user);
            $entityManager->flush();
            $this->addFlash('success', 'User deleted successfully');
        }

        return $this->redirectToRoute('admin_users');
    }
}
