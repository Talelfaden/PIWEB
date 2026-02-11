<?php

namespace App\Controller;

use App\Entity\Quiz;
use App\Entity\Question;
use App\Entity\StudentAnswer;
use App\Entity\StudentProfile;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/quiz')]
class QuizController extends AbstractController
{
    #[Route('/{id}/take', name: 'quiz_take', methods: ['GET', 'POST'])]
    #[IsGranted('ROLE_STUDENT')]
    public function take(Quiz $quiz, Request $request, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $studentProfile = $user->getStudentProfile();
        
        if (!$studentProfile) {
            $this->addFlash('error', 'Student profile not found');
            return $this->redirectToRoute('app_login');
        }

        // Check if student has already taken this quiz
        $existingAnswers = $entityManager->getRepository(StudentAnswer::class)->createQueryBuilder('sa')
            ->join('sa.question', 'q')
            ->where('sa.student = :student')
            ->andWhere('q.quiz = :quiz')
            ->setParameter('student', $studentProfile)
            ->setParameter('quiz', $quiz)
            ->getQuery()
            ->getResult();

        if (!empty($existingAnswers)) {
            $this->addFlash('info', 'You have already taken this quiz');
            return $this->redirectToRoute('quiz_results', ['id' => $quiz->getId()]);
        }

        if ($request->isMethod('POST')) {
            $score = 0;
            $totalQuestions = count($quiz->getQuestions());

            foreach ($quiz->getQuestions() as $question) {
                $answerKey = 'question_' . $question->getId();
                $studentAnswerText = $request->request->get($answerKey);

                $studentAnswer = new StudentAnswer();
                $studentAnswer->setStudent($studentProfile);
                $studentAnswer->setQuestion($question);
                $studentAnswer->setAnswer($studentAnswerText);

                // Check if answer is correct
                $isCorrect = $studentAnswerText === $question->getCorrectAnswer();
                $studentAnswer->setIsCorrect($isCorrect);

                if ($isCorrect) {
                    $score++;
                }

                $entityManager->persist($studentAnswer);
            }

            $entityManager->flush();

            $this->addFlash('success', "Quiz completed! Your score: $score/$totalQuestions");
            return $this->redirectToRoute('quiz_results', ['id' => $quiz->getId()]);
        }

        return $this->render('quiz/take.html.twig', [
            'quiz' => $quiz,
            'questions' => $quiz->getQuestions()
        ]);
    }

    #[Route('/{id}/results', name: 'quiz_results', methods: ['GET'])]
    #[IsGranted('ROLE_STUDENT')]
    public function results(Quiz $quiz, EntityManagerInterface $entityManager): Response
    {
        $user = $this->getUser();
        $studentProfile = $user->getStudentProfile();
        
        if (!$studentProfile) {
            $this->addFlash('error', 'Student profile not found');
            return $this->redirectToRoute('app_login');
        }

        $answers = $entityManager->getRepository(StudentAnswer::class)->createQueryBuilder('sa')
            ->join('sa.question', 'q')
            ->where('sa.student = :student')
            ->andWhere('q.quiz = :quiz')
            ->setParameter('student', $studentProfile)
            ->setParameter('quiz', $quiz)
            ->getQuery()
            ->getResult();

        if (empty($answers)) {
            $this->addFlash('error', 'You have not taken this quiz yet');
            return $this->redirectToRoute('quiz_take', ['id' => $quiz->getId()]);
        }

        $score = 0;
        $totalQuestions = count($quiz->getQuestions());
        
        foreach ($answers as $answer) {
            if ($answer->isCorrect()) {
                $score++;
            }
        }

        return $this->render('quiz/results.html.twig', [
            'quiz' => $quiz,
            'answers' => $answers,
            'score' => $score,
            'totalQuestions' => $totalQuestions,
            'percentage' => $totalQuestions > 0 ? round(($score / $totalQuestions) * 100) : 0
        ]);
    }
}
