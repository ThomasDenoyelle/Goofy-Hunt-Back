<?php

namespace App\Controller\Admin;

use App\Entity\MultipleChoiceRiddle;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<MultipleChoiceRiddle>
 */
class MultipleChoiceRiddleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return MultipleChoiceRiddle::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Enigme QCM')
            ->setEntityLabelInPlural('Enigmes QCM')
        ;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('question', 'Question'),
            NumberField::new('penalityValue', 'Pénalité'),
            IntegerField::new('orderNum', 'Ordre'),
            TextField::new('address', 'Adresse'),
            TextField::new('city', 'Ville'),
            TextField::new('postalCode', 'Code postal'),
            TextEditorField::new('placeDescription', 'Description du lieu'),
            AssociationField::new('treasureHunt', 'Chasse'),
            AssociationField::new('choices', 'Choix possibles'),
        ];
    }
}
