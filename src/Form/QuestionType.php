<?php

namespace App\Form;

use App\Entity\Question;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class QuestionType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('text', TextareaType::class, [
                'label' => 'Question Text',
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 3,
                    'placeholder' => 'Enter your question here...'
                ]
            ])
            ->add('options', TextareaType::class, [
                'label' => 'Answer Options (one per line)',
                'attr' => [
                    'class' => 'form-control',
                    'rows' => 4,
                    'placeholder' => 'Option A\nOption B\nOption C\nOption D',
                    'help' => 'Enter each option on a new line. The first option should be A, second B, etc.'
                ]
            ])
            ->add('correctAnswer', ChoiceType::class, [
                'label' => 'Correct Answer',
                'choices' => [
                    'Option A' => 'A',
                    'Option B' => 'B',
                    'Option C' => 'C',
                    'Option D' => 'D',
                ],
                'attr' => [
                    'class' => 'form-select'
                ]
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
