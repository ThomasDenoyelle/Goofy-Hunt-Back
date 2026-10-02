<?php

namespace App\Controller;

use App\Entity\Team;
use App\Entity\User;
use App\Form\TeamType;
use App\Repository\TeamRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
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

    #[Route('/team/new', name: 'app_team_new', requirements: ['team' => '\d+'])]
    public function new(EntityManagerInterface $entityManager, Request $request): Response
    {
        $team = new Team();
        $form = $this->createForm(TeamType::class, $team);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($team);
            $entityManager->flush();

            return $this->redirectToRoute('app_team_show', ['id' => $team->getId()]);
        }

        return $this->render('team/new.html.twig', [
            'form' => $form,
        ]);
    }
    #[Route('/team/{team}/delete', name: 'app_team_delete', requirements: ['team' => '\d+'])]
    public function delete(
        ?Team $team,
        EntityManagerInterface $entityManager,
        Request $request,
    ): Response {
        if (!$team) {
            throw $this->createNotFoundException('Team not found');
        }

        if (!$this->isGranted('ROLE_ADMIN') && $team->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException('You do not have permission to delete this team.');
        }

        if ($this->isCsrfTokenValid('team_delete_'.$team->getId(), (string) $request->request->get('_token'))) {
            $entityManager->remove($team);
            $entityManager->flush();

            $this->addFlash('success', 'Team supprimé avec succès.');
        }

        return $this->redirectToRoute('app_team_list');
    }
}
