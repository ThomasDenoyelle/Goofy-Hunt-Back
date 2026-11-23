<?php

namespace App\Form;

use App\Entity\Team;
use App\Entity\TreasureHunt;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TreasureHuntType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $user = $options['user'];
        $builder
            ->add('title', TextType::class)
            ->add('description', TextareaType::class)
            ->add('createdBy', EntityType::class, [
                'class' => Team::class,
                'choice_label' => 'name',
                'expanded' => true,
                'multiple' => false,
                'label' => false,
                'query_builder' => function (EntityRepository $er) use ($user) {
                    if (in_array('ROLE_ADMIN', $user->getRoles(), true)) {
                        return $er->createQueryBuilder('t')
                            ->orderBy('t.name', 'ASC');
                    }

                    return $er->createQueryBuilder('t')
                        ->leftJoin('t.teamates', 'u')
                        ->where('t.owner = :user OR u = :user')
                        ->setParameter('user', $user)
                        ->orderBy('t.name', 'ASC');
                },
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => TreasureHunt::class,
            'user' => null,
        ]);
    }
}
