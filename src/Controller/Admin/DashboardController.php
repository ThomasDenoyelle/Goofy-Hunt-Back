<?php

namespace App\Controller\Admin;

use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->render('admin/index.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Sae5 01 Back');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Dashboard', 'fa fa-home');
        yield MenuItem::linkToRoute('Utilisateurs', 'fas fa-user', 'admin_user_index');
        yield MenuItem::linkToRoute('Equipes', 'fas fa-list', 'admin_team_index');
        yield MenuItem::linkToRoute('Chasses aux trésors', 'fas fa-map', 'admin_treasure_hunt_index');
        yield MenuItem::linkToRoute('Essais Chasses', 'fas fa-map', 'admin_treasure_hunt_attempt_index');
        yield MenuItem::linkToRoute('Enigmes QR Code', 'fas fa-qrcode', 'admin_qr_code_riddle_index');
        yield MenuItem::linkToRoute('Enigmes QCM', 'fas fa-list', 'admin_multiple_choice_riddle_index');
        yield MenuItem::linkToRoute('Enigmes Text', 'fas fa-font', 'admin_text_field_riddle_index');
        yield MenuItem::linkToRoute('Notes', 'fas fa-star-half-stroke', 'admin_review_index');
        yield MenuItem::linkToRoute('Essais Enigmes', 'fas fa-list', 'admin_riddle_attempt_index');
    }
}
