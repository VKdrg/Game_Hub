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
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public function index(): Response
    {
        return $this->redirect(
            $this->adminUrlGenerator
                ->setController(GameCrudController::class)
                ->setAction(Action::INDEX)
                ->generateUrl()
        );
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('GameHub')
            ->setFaviconPath('favicon.svg');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');

        // gestion du catalogue
        yield MenuItem::section('Catalogue');

        yield MenuItem::linkTo(GameCrudController::class, 'Game', 'fas fa-dice-d20');
        yield MenuItem::linkTo(CategoryCrudController::class, 'Category', 'fas fa-list-ul');
        yield MenuItem::linkTo(PartyCrudController::class, 'Party', 'fas fa-ticket');

        // gestion des users
        yield MenuItem::section('Users');

        yield MenuItem::linkTo(UserCrudController::class, 'Users', 'fas fa-circle-user');
        yield MenuItem::linkTo(ReservationCrudController::class, 'Reservation', 'fas fa-scroll');

    }
}
