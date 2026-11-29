<?php

namespace App\Controller\Admin;

use App\Entity\BoardGame;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class BoardGameCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return BoardGame::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('gameName', 'Nom'),
            TextareaField::new('gameDescription', 'Description'),
            AssociationField::new('category', 'Catégorie'),
            IntegerField::new('minPlayers', 'Joueurs (min)'),
            IntegerField::new('maxPlayers', 'Joueurs (max)'),
            IntegerField::new('averageDuration', 'Durée moyenne (min)'),
            IntegerField::new('minAge', 'Âge minimum'),
            DateTimeField::new('addAt', 'Ajouté le')->hideOnForm(),
        ];
    }
}