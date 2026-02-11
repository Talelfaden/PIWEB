<?php

namespace App\Form;

use App\Entity\Group;
use App\Entity\StudentProfile;
use App\Entity\TeacherProfile;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class GroupType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('name', TextType::class, [
                'label' => 'Group Name',
                'attr' => ['placeholder' => 'e.g. Class 101 - Math']
            ])
            ->add('teacher', EntityType::class, [
                'class' => TeacherProfile::class,
                'choice_label' => function (TeacherProfile $teacher) {
                    return $teacher->getUser()->getName();
                },
                'placeholder' => 'Select a Teacher',
                'required' => true,
            ])
            ->add('students', EntityType::class, [
                'class' => StudentProfile::class,
                'choice_label' => function (StudentProfile $student) {
                    return $student->getUser()->getName();
                },
                'multiple' => true,
                'expanded' => false, // Use a multi-select dropdown, or true for checkboxes
                'required' => false,
                'attr' => ['class' => 'h-40'] // Taller select box
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Group::class,
        ]);
    }
}
