<?php

namespace App\Controller;

use App\Entity\PlayerGroup;
use App\Entity\User;
use App\Repository\PlayerGroupRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Security\Http\Attribute\CurrentUser;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class PlayerGroupController extends AbstractController
{
    public function join(
        Request $request,
        PlayerGroupRepository $playerGroupRepository,
        EntityManagerInterface $entityManager,
        #[CurrentUser] User $user,
    ): JsonResponse {
        $data = json_decode($request->getContent(), true) ?? [];
        $code = strtoupper(trim($data['groupCode'] ?? ''));

        if ('' === $code) {
            return $this->json(['error' => 'Le code du groupe est requis.'], 400);
        }

        $group = $playerGroupRepository->findOneBy(['groupCode' => $code]);
        if (!$group) {
            return $this->json(['error' => 'Aucun groupe trouvé avec ce code.'], 404);
        }
        if (
            $group->getOwner() === $user
            || $group->getPlayers()->contains($user)
        ) {
            return $this->json([
                'error' => 'Vous faites déjà partie de ce groupe.',
            ], 409);
        }

        $group->addPlayer($user);
        $entityManager->flush();

        return $this->json([
            'id' => $group->getId(),
            'groupName' => $group->getGroupName(),
        ]);
    }

    public function leave(
        PlayerGroup $playerGroup,
        EntityManagerInterface $entityManager,
        #[CurrentUser] User $user,
    ): JsonResponse {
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

    public function memberOfList(
        #[CurrentUser] User $user,
    ): JsonResponse {
        $playerGroups = $user->getPlayerGroups()
            ->filter(fn (PlayerGroup $playerGroup) => $playerGroup->getOwner() !== $user)
            ->toArray();

        return $this->json([
            'playerGroups' => array_values(array_map(fn (PlayerGroup $playerGroup) => [
                'id' => $playerGroup->getId(),
                'groupName' => $playerGroup->getGroupName(),
            ], $playerGroups)),
        ]);
    }

    public function ownerOfList(
        PlayerGroupRepository $playerGroupRepository,
        #[CurrentUser] User $user,
    ): JsonResponse {
        $playerGroups = $playerGroupRepository->findBy([
            'owner' => $user,
        ]);

        return $this->json([
            'playerGroups' => array_map(fn (PlayerGroup $playerGroup) => [
                'id' => $playerGroup->getId(),
                'groupName' => $playerGroup->getGroupName(),
                'groupCode' => $playerGroup->getGroupCode(),
                'playersCount' => $playerGroup->getPlayers()->count(),
            ], $playerGroups),
        ]);
    }
}
