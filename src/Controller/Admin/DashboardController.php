<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use EasyCorp\Bundle\EasyAdminBundle\Config\Action;



#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{

    public function __construct(
        private readonly AdminUrlGenerator $adminUrlGenerator
    )
    {

    }

    public function index(): Response
    {
        return $this->render('admin/dashboard/index.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('ReservApp Maxime')
            ->renderContentMaximized();
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        // yield MenuItem::linkTo(SomeCrudController::class, 'The Label', 'fas fa-list');

        // Séparateur ou titre de section
        yield MenuItem::section('Gestion');

        // Liens vers vos CRUD (remplacez par vos propres entités)
        yield MenuItem::linkTo(ReservationCrudController::class, 'Réservations', 'fas fa-calendar-check')
            ->setAction(Action::INDEX);
        yield MenuItem::linkTo(UtilisateurCrudController::class, 'Utilisateurs', 'fas fa-users')
            ->setAction(Action::INDEX);
        yield MenuItem::linkTo(EntraineurCrudController::class, 'Entraineurs', 'fas fa-chalkboard-user')
            ->setAction(Action::INDEX);
        yield MenuItem::linkTo(ActiviteCrudController::class, 'Activite', 'fas fa-dumbbell')
            ->setAction(Action::INDEX);
        yield MenuItem::linkTo(SeanceCrudController::class, 'Seance', 'fas fa-clock')
            ->setAction(Action::INDEX);

        // Lien vers le site public
        yield MenuItem::section('Navigation');
        yield MenuItem::linkToUrl('Retour au site', 'fas fa-arrow-left', '/');
    }
}
