<?php

namespace App\Form;

use App\Entity\Question;
use App\Entity\Quiz;
use App\Entity\Lesson;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class QuestionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('text', TextareaType::class, [
                'label' => 'Question Text',
                'attr' => ['class' => 'form-control', 'rows' => 3],
            ])
            ->add('options', TextareaType::class, [
                'label' => 'Answer Options (comma-separated)',
                'attr' => ['class' => 'form-control', 'rows' => 2, 'placeholder' => 'e.g., Option 1, Option 2, Option 3'],
                'help' => 'Enter options separated by commas',
            ])
            ->add('correctAnswer', TextType::class, [
                'label' => 'Correct Answer',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('quiz', EntityType::class, [
                'class' => Quiz::class,
                'choice_label' => fn($quiz) => "Quiz {$quiz->getId()} - {$quiz->getLesson()->getTitle()}",
                'label' => 'Quiz',
                'attr' => ['class' => 'form-control'],
                'placeholder' => 'Select a quiz',
                'required' => true,
            ])
            ->add('lesson', EntityType::class, [
                'class' => Lesson::class,
                'choice_label' => fn($lesson) => "{$lesson->getTitle()} ({$lesson->getSubject()})",
                'label' => 'Lesson (Optional)',
                'required' => false,
                'attr' => ['class' => 'form-control'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Question::class,
        ]);
    }
}
