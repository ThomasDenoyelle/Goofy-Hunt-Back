<?php

namespace App\Form;

use App\Entity\User;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\NotBlank;

class UserType extends AbstractType
{
    private const LABEL_CLASS = 'block text-lg font-bold text-secondary mb-1';
    private const INPUT_CLASS = 'w-full bg-base-200 border-2 border-secondary/60 rounded-xl px-4 py-2.5 text-base-content placeholder-base-content/50 focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition';

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $isEdit = !empty($options['data']?->getId());

        $builder
            ->add('firstname', TextType::class, [
                'label' => 'Prénom',
                'label_attr' => ['class' => self::LABEL_CLASS],
                'attr' => [
                    'class' => self::INPUT_CLASS,
                    'placeholder' => 'ex: John',
                ],
                'required' => true,
            ])
            ->add('lastname', TextType::class, [
                'label' => 'Nom',
                'label_attr' => ['class' => self::LABEL_CLASS],
                'attr' => [
                    'class' => self::INPUT_CLASS,
                    'placeholder' => 'ex: Doe',
                ],
                'required' => true,
            ])
            ->add('email', EmailType::class, [
                'label' => 'Platypus email',
                'label_attr' => ['class' => self::LABEL_CLASS],
                'attr' => [
                    'class' => self::INPUT_CLASS,
                    'placeholder' => 'nom.prenom@univ-reims.fr',
                ],
                'required' => true,
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'invalid_message' => 'Les deux mots de passe doivent être identiques.',
                'required' => true,
                'first_options' => [
                    'label' => 'Mot de passe',
                    'label_attr' => ['class' => self::LABEL_CLASS],
                    'attr' => [
                        'class' => self::INPUT_CLASS,
                    ],
                ],
                'second_options' => [
                    'label' => 'Confirmer le mot de passe',
                    'label_attr' => ['class' => self::LABEL_CLASS],
                    'attr' => [
                        'class' => self::INPUT_CLASS,
                    ],
                ],
                'constraints' => [
                    new NotBlank(
                        message: 'Veuillez saisir un mot de passe',
                    ),
                    new Length(
                        min: 4,
                        max: 4096,
                        minMessage: 'Le mot de passe doit comporter au moins {{ limit }} caractères',
                    ),
                ],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => User::class,
        ]);
    }
}
