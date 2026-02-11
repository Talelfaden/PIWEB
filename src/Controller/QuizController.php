<?php

namespace App\Controller;

use App\Entity\Quiz;
use App\Entity\StudentAnswer;
use App\Form\QuizType;
use App\Repository\QuizRepository;
use App\Repository\QuestionRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/quiz')]
final class QuizController extends AbstractController
{
    #[Route('/', name: 'app_quiz_index', methods: ['GET'])]
    public function index(QuizRepository $quizRepository, Request $request): Response
    {
        $search = $request->query->get('search');
        $subject = $request->query->get('subject');
        $minDifficulty = $request->query->get('min_difficulty');
        $maxDifficulty = $request->query->get('max_difficulty');

        if ($search) {
            $quizzes = $quizRepository->findBySearch($search);
        } elseif ($subject) {
            $quizzes = $quizRepository->findBySubject($subject);
        } elseif ($minDifficulty && $maxDifficulty) {
            $quizzes = $quizRepository->findByDifficultyRange((int)$minDifficulty, (int)$maxDifficulty);
        } else {
            $quizzes = $quizRepository->findAll();
        }

        return $this->render('quiz/index.html.twig', [
            'quizzes' => $quizzes,
            'search' => $search,
            'subject' => $subject,
            'min_difficulty' => $minDifficulty,
            'max_difficulty' => $maxDifficulty,
        ]);
    }

    #[Route('/new', name: 'app_quiz_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $quiz = new Quiz();
        $form = $this->createForm(QuizType::class, $quiz);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($quiz);
            $entityManager->flush();

            return $this->redirectToRoute('app_quiz_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('quiz/new.html.twig', [
            'quiz' => $quiz,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_quiz_show', methods: ['GET'])]
    public function show(Quiz $quiz): Response
    {
        return $this->render('quiz/show.html.twig', [
            'quiz' => $quiz,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_quiz_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Quiz $quiz, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(QuizType::class, $quiz);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_quiz_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('quiz/edit.html.twig', [
            'quiz' => $quiz,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_quiz_delete', methods: ['POST'])]
    public function delete(Request $request, Quiz $quiz, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$quiz->getId(), $request->request->get('_token'))) {
            $entityManager->remove($quiz);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_quiz_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/{id}/take', name: 'app_quiz_take', methods: ['GET', 'POST'])]
    public function take(Request $request, Quiz $quiz, EntityManagerInterface $entityManager): Response
    {
        if ($request->isMethod('POST')) {
            // Process quiz submission
            $submissions = $request->request->all();
            $score = 0;
            $totalQuestions = $quiz->getQuestions()->count();
            $answers = [];

            foreach ($quiz->getQuestions() as $question) {
                $submittedAnswer = $submissions['question_' . $question->getId()] ?? null;
                $correctAnswer = trim($question->getCorrectAnswer());
                $submittedAnswer = $submittedAnswer ? trim($submittedAnswer) : null;
                
                $answers[$question->getId()] = [
                    'question' => $question->getText(),
                    'submitted' => $submittedAnswer,
                    'correct' => $correctAnswer,
                    'is_correct' => $submittedAnswer === $correctAnswer
                ];
                
                if ($submittedAnswer === $correctAnswer) {
                    $score++;
                }
            }

            return $this->render('quiz/results.html.twig', [
                'score' => $score,
                'total' => $totalQuestions,
                'quiz' => $quiz,
                'answers' => $answers,
            ]);
        }

        return $this->render('quiz/take.html.twig', [
            'quiz' => $quiz,
        ]);
    }
}