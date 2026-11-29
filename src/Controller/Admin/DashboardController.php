<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function __construct(private AdminUrlGenerator $adminUrlGenerator)
    {
    }
    public function index(): Response
    {
        return $this->redirect(
            $this->adminUrlGenerator
                ->setController(BoardGameCrudController::class)
                ->setAction(Action::INDEX)
                ->generateUrl()
        );
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Gamehub');
    }

    public function configureMenuItems(): iterable

    {   yield MenuItem::linkToDashboard('Accueil', 'fa fa-home');
        
        //Gestion de catalogue
        yield MenuItem::section('Liste de jeux');
        yield MenuItem::linkTo(BoardGameCrudController::class, 'Jeux de société', 'fa fa-dice' );
        yield MenuItem::linkTo(CategoryCrudController::class, 'Catégories', 'fa fa-tags', );

        //Gestion des soirées
        yield MenuItem::linkTo(PartyGameCrudController::class, 'Soirées', 'fa fa-calendar', );
       

        //Gestion des utilisateurs
        yield MenuItem::section('Gestion des participants');
        yield MenuItem::linkTo(UserCrudController::class, 'Utilisateurs', 'fa fa-user', );
        yield MenuItem::linkTo(ReservationCrudController::class, 'Réservations', 'fa fa-ticket', );
    }
}
