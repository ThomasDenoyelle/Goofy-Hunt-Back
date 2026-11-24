<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Email;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class RegistrationFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('email', TextType::class, [
                'label' => 'Email',
                'required' => true,
                'attr' => [
                    'class' => 'w-full bg-base-200 border-2 border-secondary/60 rounded-xl px-4 py-2.5 text-base-content placeholder-base-content/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition',
                    'placeholder' => 'Entrez votre email',
                ],
                'constraints' => [
                    new NotBlank(message: 'Entrer une adresse email'),
                    new Email(message: 'Email {{ value }} non valide.'),
                    new Length(max: 180, maxMessage: 'Votre email ne doit pas dépasser {{ limit }} caracteres'),
                ],
                'label_attr' => [
                    'class' => 'block text-lg font-bold text-secondary mb-1',
                ],
            ])
            ->add('firstname', TextType::class, [
                'label' => 'Prénom',
                'required' => true,
                'attr' => [
                    'class' => 'w-full bg-base-200 border-2 border-secondary/60 rounded-xl px-4 py-2.5 text-base-content placeholder-base-content/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition',
                    'placeholder' => 'Entrez votre prénom',
                ],
                'constraints' => [
                    new NotBlank(message: 'Entrer un prénom'),
                    new Length(max: 100, maxMessage: 'Votre prénom ne doit pas dépasser {{ limit }} caracteres'),
                ],
                'label_attr' => [
                    'class' => 'block text-lg font-bold text-secondary mb-1',
                ],
            ])
            ->add('lastname', TextType::class, [
                'label' => 'Nom',
                'required' => true,
                'attr' => [
                    'class' => 'w-full bg-base-200 border-2 border-secondary/60 rounded-xl px-4 py-2.5 text-base-content placeholder-base-content/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition',
                    'placeholder' => 'Entrez votre nom',
                ],
                'constraints' => [
                    new NotBlank(message: 'Entrer un nom'),
                    new Length(max: 150, maxMessage: 'Votre nom ne doit pas dépasser {{ limit }} caracteres'),
                ],
                'label_attr' => [
                    'class' => 'block text-lg font-bold text-secondary mb-1',
                ],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'invalid_message' => 'Les mots de passe doivent correspondre.',
                'mapped' => false,
                'first_options' => [
                    'label' => 'Mot de passe',
                    'label_attr' => [
                        'class' => 'block text-lg font-bold text-secondary mb-1',
                    ],
                    'attr' => [
                        'placeholder' => 'Entrez votre mot de passe',
                        'autocomplete' => 'new-password',
                        'class' => 'w-full bg-base-200 border-2 border-secondary/60 rounded-xl px-4 py-2.5 text-base-content placeholder-base-content/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition',
                    ],
                    'constraints' => [
                        new NotBlank(
                            message: 'Please enter a password',
                        ),
                        new Length(
                            min: 6,
                            max: 4096,
                            minMessage: 'Votre mot de passe doit contenir au moins {{ limit }} caracteres',
                            maxMessage: 'Votre mot de passe doit contenir au plus {{ limit }} caracteres',
                        ),
                    ],
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'attr' => [
                        'placeholder' => 'Confirmez votre mot de passe',
                        'autocomplete' => 'new-password',
                        'class' => 'w-full bg-base-200 border-2 border-secondary/60 rounded-xl px-4 py-2.5 text-base-content placeholder-base-content/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition',
                    ],
                    'label_attr' => [
                        'class' => 'block text-lg font-bold text-secondary mb-1',
                    ],
                ],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
