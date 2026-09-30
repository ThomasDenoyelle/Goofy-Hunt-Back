<?php

declare(strict_types=1);

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProviderInterface;
use App\Dto\UserAvatar;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;

/**
 * @implements ProviderInterface<UserAvatar>
 */
class UserAvatarProvider implements ProviderInterface
{
    public function __construct(
        private Security $security,
    ) {
    }

    public function provide(
        Operation $operation,
        array $uriVariables = [],
        array $context = [],
    ): ?UserAvatar {
        $user = $this->security->getUser();

        if (!$user instanceof User) {
            return null;
        }

        return new UserAvatar(
            $user->getAvatarName()
        );
    }
}
