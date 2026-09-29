<?php

namespace App\Controller\Admin;

use App\Entity\QrCodeRiddle;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

/**
 * @extends AbstractCrudController<QrCodeRiddle>
 */
class QrCodeRiddleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return QrCodeRiddle::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Enigme QR Code')
            ->setEntityLabelInPlural('Enigmes QR Code')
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
            TextField::new('qrCodeValue', 'Réponse'),
            AssociationField::new('treasureHunt', 'Chasse'),
        ];
    }
}
