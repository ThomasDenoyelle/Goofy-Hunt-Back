<?php

namespace App\Controller\Admin;

use App\Entity\RiddleAttempt;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<RiddleAttempt>
 */
class RiddleAttemptCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return RiddleAttempt::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Essai énigme')
            ->setEntityLabelInPlural('Essais énigme')
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            NumberField::new('solvingTime'),
            BooleanField::new('isValid', "Réussite de l'énigme"),
            TextField::new('answer', 'Réponse'),
            DateField::new('startedAt', 'Date de début'),
            DateField::new('finishedAt', 'Date de fin'),
            AssociationField::new('treasureHuntAttempt', 'Chasse au trésor'),
            AssociationField::new('riddle', 'Enigme'),
        ];
    }
}
