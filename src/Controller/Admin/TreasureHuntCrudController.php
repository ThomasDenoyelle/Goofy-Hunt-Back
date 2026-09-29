<?php

namespace App\Controller\Admin;

use App\Entity\TreasureHunt;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<TreasureHunt>
 */
class TreasureHuntCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return TreasureHunt::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Chasse')
            ->setEntityLabelInPlural('Chasses')
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('title', 'Nom de la hunt'),
            TextField::new('description', 'Description'),
            AssociationField::new('createdBy', 'Equipe concepteur'),
        ];
    }
}
