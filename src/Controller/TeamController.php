<?php

namespace App\Controller;

use App\Entity\Team;
use App\Entity\User;
use App\Form\TeamType;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class TeamController extends AbstractController
{
    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/teams', name: 'app_team_list')]
    public function index(): Response
    {
        return $this->render('team/list.html.twig');
    }

    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/team/{team}/show', name: 'app_team_show', requirements: ['team' => '\d+'])]
    public function show(?Team $team, UserRepository $userRepository): Response
    {
        $members = $userRepository->findByIsMemberOfTeam($team);
        $jtrUsers = $userRepository->findByRequestedToJoinATeam($team);

        return $this->render('team/show.html.twig', [
            'team' => $team,
            'members' => $members,
            'jtrUsers' => $jtrUsers,
        ]);
    }

    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/team/new', name: 'app_team_new')]
    public function new(EntityManagerInterface $entityManager, Request $request, #[CurrentUser] User $user): Response
    {
        $team = new Team();
        $form = $this->createForm(TeamType::class, $team);

        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $team->setOwner($user);
            $entityManager->persist($team);
            $entityManager->flush();

            return $this->redirectToRoute('app_team_show', ['team' => $team->getId()]);
        }

        return $this->render('team/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[IsGranted('IS_AUTHENTICATED_FULLY')]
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

    #[IsGranted('IS_AUTHENTICATED_FULLY')]
    #[Route('/team/{team}/quit', name: 'app_team_quit', requirements: ['team' => '\d+'])]
    public function quit(
        ?Team $team,
        EntityManagerInterface $entityManager,
        Request $request,
        #[CurrentUser] User $currentUser,
    ): Response {
        if (!$team) {
            throw $this->createNotFoundException('Team not found');
        }

        if (!in_array($currentUser, $team->getTeamates()->toArray())) {
            throw $this->createAccessDeniedException("You're not in this team");
        }
        if ($this->isCsrfTokenValid('team_quit_'.$team->getId().'_'.$currentUser->getId(), (string) $request->request->get('_token'))) {
            $team->removeTeamate($currentUser);
            $entityManager->flush();

            $this->addFlash('success', 'Team quitté avec succès.');
        }

        return $this->redirectToRoute('app_team_list');
    }
}
