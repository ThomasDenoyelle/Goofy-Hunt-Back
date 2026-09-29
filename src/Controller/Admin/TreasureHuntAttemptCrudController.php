<?php

namespace App\Controller\Admin;

use App\Entity\TreasureHuntAttempt;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<TreasureHuntAttempt>
 */
class TreasureHuntAttemptCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return TreasureHuntAttempt::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Essai Chasse')
            ->setEntityLabelInPlural('Essais Chasses')
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            NumberField::new('totalTime', 'Temps total'),
            DateField::new('startedAt', 'Date de début'),
            DateField::new('completedAt', 'Date de fin'),
            TextField::new('status', 'Status'),
        ];
    }
}
