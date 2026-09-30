<?php

namespace App\Controller;

use App\Entity\Team;
use App\Entity\User;
use App\Repository\TeamRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;

final class TeamController extends AbstractController
{
    #[Route('/teams', name: 'app_team_list')]
    public function index(TeamRepository $teamRepository, #[CurrentUser] User $currentUser): Response
    {
        $CurrentUserTeamList = $teamRepository->findByUserMemberOf($currentUser);

        return $this->render('team/list.html.twig', [
            'current_user_team_list' => $CurrentUserTeamList,
        ]);
    }

    #[Route('/team/{team}/show', name: 'app_team_show', requirements: ['team' => '\d+'])]
    public function show(?Team $team, UserRepository $userRepository): Response
    {
        $members = $userRepository->findByIsMemberOfTeam($team);

        return $this->render('team/show.html.twig', [
            'team' => $team,
            'members' => $members,
        ]);
    }
}
