<?php

namespace App\Controller\Admin;

use App\Entity\PartyGame;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class PartyGameCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return PartyGame::class;
    }

    
    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('partyName', 'Nom de la soirée'),
            TextareaField::new('partyDescription', 'Description'),
            AssociationField::new('boardGame', 'Jeux'),
            DateTimeField::new('partyDate', 'Date de la soirée')->setFormat('yyyy.MM.dd G \'at\' HH:mm:ss zzz'),
            IntegerField::new('capacity', 'Nombre de participants'),
        ];
    }
    
}
