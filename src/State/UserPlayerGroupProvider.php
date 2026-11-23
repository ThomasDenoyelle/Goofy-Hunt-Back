<?php

namespace App\State;

use ApiPlatform\Metadata\HttpOperation;
use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Entity\PlayerGroup;
use App\Entity\User;
use App\Repository\PlayerGroupRepository;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * @implements ProviderInterface<PlayerGroup>
 */
final class UserPlayerGroupProvider implements ProviderInterface
{
    public function __construct(
        private Security $security,
        private PlayerGroupRepository $playerGroupRepository,
    ) {
    }

    /**
     * @return PlayerGroup[]
     */
    public function provide(Operation $operation, array $uriVariables = [], array $context = []): array
    {
        /** @var User|null $user */
        $user = $this->security->getUser();
        if (!$user) {
            return [];
        }

        if ($operation instanceof HttpOperation && '/player_groups/owner_of' === $operation->getUriTemplate()) {
            return $this->playerGroupRepository->findBy(['owner' => $user]);
        }

        return $user->getPlayerGroups()
            ->filter(fn (PlayerGroup $group) => $group->getOwner() !== $user)
            ->getValues();
    }
}
