<?php

namespace App\Controller;

use App\Entity\PlayerGroup;
use App\Entity\User;
use App\Repository\PlayerGroupRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class PlayerGroupController extends AbstractController
{
    #[Route('/api/player-groups/join', name: 'app_player_group_join', methods: ['POST'])]
    public function join(
        Request $request,
        PlayerGroupRepository $playerGroupRepository,
        EntityManagerInterface $entityManager,
    ): JsonResponse {
        /** @var User $user */
        $user = $this->getUser();
        $data = json_decode($request->getContent(), true) ?? [];
        $code = strtoupper(trim($data['groupCode'] ?? ''));

        if ('' === $code) {
            return $this->json(['error' => 'Le code du groupe est requis.'], 400);
        }

        $group = $playerGroupRepository->findOneBy(['groupCode' => $code]);
        if (!$group) {
            return $this->json(['error' => 'Aucun groupe trouvé avec ce code.'], 404);
        }
        if ($group->getPlayers()->contains($user)) {
            return $this->json(['error' => 'Vous faites déjà partie de ce groupe.'], 409);
        }

        $group->addPlayer($user);
        $entityManager->flush();

        return $this->json([
            'id' => $group->getId(),
            'groupName' => $group->getGroupName(),
        ]);
    }

    #[Route('/api/player-groups/{playerGroup}/leave', name: 'app_player_group_leave', methods: ['POST'])]
    public function leave(
        PlayerGroup $playerGroup,
        EntityManagerInterface $entityManager,
    ): JsonResponse {
        /** @var User $user */
        $user = $this->getUser();

        if ($playerGroup->getOwner() === $user) {
            return $this->json(['error' => 'Le propriétaire ne peut pas quitter son groupe, il doit le supprimer.'], 400);
        }

        if (!$playerGroup->getPlayers()->contains($user)) {
            return $this->json(['error' => 'Vous ne faite pas partie de ce groupe'], 403);
        }

        $playerGroup->removePlayer($user);
        $entityManager->flush();

        return $this->json([
            'id' => $playerGroup->getId(),
            'groupName' => $playerGroup->getGroupName(),
        ]);
    }
}
