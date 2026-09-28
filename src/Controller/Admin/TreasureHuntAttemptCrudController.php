<?php

namespace App\Controller\Admin;

use App\Entity\TreasureHuntAttempt;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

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
            NumberField::new('totalTime')
                ->setLabel('Temps total'),
            DateField::new('startedAt')
                ->setLabel('Date de début'),
            DateField::new('completedAt')
                ->setLabel('Date de fin'),
            TextField::new('status')
                ->setLabel('Status'),
        ];
    }
}
