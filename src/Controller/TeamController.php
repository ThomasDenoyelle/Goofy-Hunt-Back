<?php

namespace App\Controller;

use App\Repository\TeamRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TeamController extends AbstractController
{
    #[Route('/teams', name: 'app_team_list')]
    public function index(TeamRepository $teamRepository): Response
    {
        $globalTeamList = $teamRepository->findAll();

        // $userTeamList waiting for auth
        return $this->render('team/list.html.twig', [
            'global_team_list' => $globalTeamList,
        ]);
    }
}
