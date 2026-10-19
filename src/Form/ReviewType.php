<?php

namespace App\Form;

use App\Entity\Review;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ReviewType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('rating', ChoiceType::class, [
                'label' => 'Votre note',
                'label_attr' => ['class' => 'label-text font-bold text-base'],
                'choices' => [
                    '1' => 1,
                    '2' => 2,
                    '3' => 3,
                    '4' => 4,
                    '5' => 5,
                ],
                'required' => true,
                'expanded' => true,
                'multiple' => false,
                'choice_attr' => function ($choice, $key, $value) {
                    return ['class' => 'mask mask-star bg-primary'];
                },
            ])
            ->add('comment', TextareaType::class, [
                'label' => 'Votre commentaire',
                'label_attr' => ['class' => 'label-text font-bold text-base'],
                'required' => true,
                'attr' => [
                    'class' => 'textarea textarea-bordered h-24 rounded-xl text-base w-full',
                    'placeholder' => "Qu'avez-vous pensé de cette chasse au trésor ?",
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Review::class,
            'csrf_protection' => false,
        ]);
    }
}
