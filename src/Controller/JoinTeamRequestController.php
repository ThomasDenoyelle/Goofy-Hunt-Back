<?php

namespace App\Controller;

use App\Entity\JoinTeamRequest;
use App\Entity\Team;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JoinTeamRequestController extends AbstractController
{
    #[Route('/jtr/{user}/{team}', name: 'app_join_team_request', methods: 'POST')]
    public function new(User $user, Team $team, EntityManagerInterface $entityManager, Request $request): Response
    {
        if (
            $user !== $this->getUser()
            || $user !== $team->getOwner()
            || in_array($user, (array) $team->getTeamates())
        ) {
            throw $this->createAccessDeniedException('You do not have permission to create this request');
        }

        if ($this->isCsrfTokenValid('jtr_'.$user->getId().'_'.$team->getId(), (string) $request->request->get('_token'))) {
            $joinTeamRequest = new JoinTeamRequest();
            $joinTeamRequest->setMember($user);
            $joinTeamRequest->setTeam($team);
            $entityManager->persist($joinTeamRequest);
            $entityManager->flush();

            $this->addFlash('success', 'Demande de rejoindre bien envoyée');
        }

        return $this->redirectToRoute('app_team_show', ['team' => $team->getId()]);
    }
}
