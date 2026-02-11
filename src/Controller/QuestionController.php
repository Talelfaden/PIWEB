<?php

namespace App\Controller;

use App\Entity\Question;
use App\Form\QuestionType;
use App\Repository\QuestionRepository;
use App\Repository\QuizRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/question')]
final class QuestionController extends AbstractController
{
    #[Route(name: 'app_question_index', methods: ['GET'])]
    public function index(QuestionRepository $questionRepository): Response
    {
        return $this->render('question/index.html.twig', [
            'questions' => $questionRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_question_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, ?QuizRepository $quizRepository = null): Response
    {
        $question = new Question();
        $quizId = $request->query->get('quiz_id');
        
        // Pre-select quiz if quiz_id is provided
        if ($quizId && $quizRepository) {
            $quiz = $quizRepository->find($quizId);
            if ($quiz) {
                $question->setQuiz($quiz);
            }
        }
        
        $form = $this->createForm(QuestionType::class, $question);
        $form->handleRequest($request);

        // Handle quick form submission (from quiz show page)
        if ($request->isMethod('POST') && $request->request->has('text')) {
            $question->setText($request->request->get('text'));
            $question->setOptions($request->request->get('options'));
            $question->setCorrectAnswer($request->request->get('correctAnswer'));
            
            // Validate the question data
            $errors = $this->validateQuestion($question);
            if (empty($errors)) {
                $entityManager->persist($question);
                $entityManager->flush();

                // Redirect to quiz show page if quiz_id was provided
                if ($question->getQuiz()) {
                    $this->addFlash('success', 'Question added successfully!');
                    return $this->redirectToRoute('app_quiz_show', ['id' => $question->getQuiz()->getId()], Response::HTTP_SEE_OTHER);
                }

                return $this->redirectToRoute('app_question_index', [], Response::HTTP_SEE_OTHER);
            } else {
                foreach ($errors as $error) {
                    $this->addFlash('error', $error);
                }
            }
        }

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($question);
            $entityManager->flush();

            // Redirect to quiz show page if quiz_id was provided
            if ($question->getQuiz()) {
                $this->addFlash('success', 'Question added successfully!');
                return $this->redirectToRoute('app_quiz_show', ['id' => $question->getQuiz()->getId()], Response::HTTP_SEE_OTHER);
            }

            return $this->redirectToRoute('app_question_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('question/new.html.twig', [
            'question' => $question,
            'form' => $form,
        ]);
    }
    
    private function validateQuestion(Question $question): array
    {
        $errors = [];
        
        if (empty($question->getText())) {
            $errors[] = 'Question text cannot be empty';
        }
        
        if (empty($question->getOptions())) {
            $errors[] = 'Answer options cannot be empty';
        } elseif (!str_contains($question->getOptions(), ',')) {
            $errors[] = 'Options must be comma-separated with at least 2 options';
        }
        
        if (empty($question->getCorrectAnswer())) {
            $errors[] = 'Correct answer cannot be empty';
        }
        
        return $errors;
    }

    #[Route('/{id}', name: 'app_question_show', methods: ['GET'])]
    public function show(Question $question): Response
    {
        return $this->render('question/show.html.twig', [
            'question' => $question,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_question_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Question $question, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(QuestionType::class, $question);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_question_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('question/edit.html.twig', [
            'question' => $question,
            'form' => $form,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_question_delete', methods: ['POST'])]
    public function delete(Request $request, Question $question, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$question->getId(), $request->request->get('_token'))) {
            $entityManager->remove($question);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_question_index', [], Response::HTTP_SEE_OTHER);
    }
}
