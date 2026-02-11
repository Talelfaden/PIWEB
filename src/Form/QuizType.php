<?php

namespace App\Form;

use App\Entity\Quiz;
use App\Entity\Lesson;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class QuizType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lesson', EntityType::class, [
                'class' => Lesson::class,
                'choice_label' => fn($lesson) => "{$lesson->getTitle()} ({$lesson->getSubject()})",
                'label' => 'Lesson',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('difficulty', IntegerType::class, [
                'label' => 'Difficulty Level (1-5)',
                'attr' => ['class' => 'form-control', 'min' => 1, 'max' => 5],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Quiz::class,
        ]);
    }
}
