<?php

namespace App\Controller;

use App\Entity\JoinTeamRequest;
use App\Entity\Team;
use App\Entity\User;
use App\Repository\JoinTeamRequestRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class JoinTeamRequestController extends AbstractController
{
    #[Route('/jtr/{user}/{team}', name: 'app_jtr_new', methods: 'POST')]
    public function new(User $user, Team $team, EntityManagerInterface $entityManager, Request $request): Response
    {
        if (
            $user !== $this->getUser()
            || $user === $team->getOwner()
            || in_array($user, (array) $team->getTeamates())
        ) {
            throw $this->createAccessDeniedException('You do not have permission to create this request');
        }

        if ($this->isCsrfTokenValid('jtr_new_'.$user->getId().'_'.$team->getId(), (string) $request->request->get('_token'))) {
            $joinTeamRequest = new JoinTeamRequest();
            $joinTeamRequest->setMember($user);
            $joinTeamRequest->setTeam($team);
            $entityManager->persist($joinTeamRequest);
            $entityManager->flush();

            $this->addFlash('success', 'Demande de rejoindre bien envoyée');
        }

        return $this->redirectToRoute('app_team_show', ['team' => $team->getId()]);
    }

    #[Route('/jtr/{user}/{team}/accept', name: 'app_jtr_accept', methods: 'POST')]
    public function accept(
        User $user,
        Team $team,
        EntityManagerInterface $entityManager,
        Request $request,
        JoinTeamRequestRepository $joinTeamRequestRepository,
    ): JsonResponse {
        if (in_array($user, (array) $team->getTeamates())) {
            return new JsonResponse([
                'success' => false,
                'message' => 'User already in team',
            ], Response::HTTP_BAD_REQUEST);
        } elseif ($this->getUser() !== $team->getOwner()) {
            return new JsonResponse([
                'success' => false,
                'message' => 'You do not have permission to accept this request',
            ], Response::HTTP_BAD_REQUEST);
        }

        if ($this->isCsrfTokenValid('jtr_accept_'.$user->getId().'_'.$team->getId(), (string) $request->request->get('_token'))) {
            $joinTeamRequest = $joinTeamRequestRepository->findBy(['team' => $team->getId(), 'member' => $user->getId()])[0];
            $entityManager->remove($joinTeamRequest);
            $team->addTeamate($user);
            $entityManager->flush();

            return new JsonResponse([
                'success' => true,
                'message' => 'Join Team Request Handled successfully',
            ]);
        }

        return new JsonResponse([
            'success' => false,
            'message' => 'CsrfToken is not valid',
        ]);
    }

    #[Route('/jtr/{user}/{team}/deny', name: 'app_jtr_deny', methods: 'POST')]
    public function deny(
        User $user,
        Team $team,
        EntityManagerInterface $entityManager,
        Request $request,
        JoinTeamRequestRepository $joinTeamRequestRepository,
    ): JsonResponse {
        if (in_array($user, (array) $team->getTeamates())) {
            return new JsonResponse([
                'success' => false,
                'message' => 'User already in team',
            ], Response::HTTP_BAD_REQUEST);
        } elseif ($this->getUser() !== $team->getOwner()) {
            return new JsonResponse([
                'success' => false,
                'message' => 'You do not have permission to accept this request',
            ], Response::HTTP_BAD_REQUEST);
        }

        if ($this->isCsrfTokenValid('jtr_deny_'.$user->getId().'_'.$team->getId(), (string) $request->request->get('_token'))) {
            $joinTeamRequest = $joinTeamRequestRepository->findBy(['team' => $team->getId(), 'member' => $user->getId()])[0];
            $entityManager->remove($joinTeamRequest);
            $entityManager->flush();

            return new JsonResponse([
                'success' => true,
                'message' => 'Join Team Request Handled successfully',
            ]);
        }

        return new JsonResponse([
            'success' => false,
            'message' => 'CsrfToken is not valid',
        ]);
    }
}
