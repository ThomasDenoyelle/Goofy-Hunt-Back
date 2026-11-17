<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\PlayerGroupRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class PlayerGroupController extends AbstractController
{
    #[Route('/api/player-group/join', name: 'app_player_group')]
    public function join(
        Request $request,
        PlayerGroupRepository $playerGroupRepository,
        EntityManagerInterface $entityManager,
    ): JsonResponse {
        /** @var User $user */
        $user = $this->getUser();
        $data = json_decode($request->getContent(), true);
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
}
