<?php

namespace App\Controller\Admin;

use App\Entity\Review;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;

/**
 * @extends AbstractCrudController<Review>
 */
class ReviewCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Review::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            NumberField::new('rating', 'Note')->setNumDecimals(1)->setHtmlAttribute('step', '0.5')->setHtmlAttribute('min', '0.5')->setHtmlAttribute('max', '5'),
            TextEditorField::new('comment', 'Commentaire'),
            DateField::new('reviewDate', 'Date de publication'),
            AssociationField::new('reviewer', 'Utilisateur'),
            AssociationField::new('treasureHunts', 'Chasse au trésor'),
        ];
    }
}
