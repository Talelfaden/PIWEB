<?php

namespace App\Controller;

use App\Entity\Quiz;
use App\Entity\Lesson;
use App\Entity\Question;
use App\Form\QuizType;
use App\Form\QuestionType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin')]
class QuizAdminController extends AbstractController
{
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
}
