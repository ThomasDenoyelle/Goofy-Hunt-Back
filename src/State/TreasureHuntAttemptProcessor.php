<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\TreasureHuntAttempt;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * @implements ProcessorInterface<mixed, TreasureHuntAttempt>
 */
class TreasureHuntAttemptProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<mixed, TreasureHuntAttempt> $persistProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private readonly ProcessorInterface $persistProcessor,
        private readonly Security $security,
    ) {
    }

    /**
     * @throws \Throwable
     */
    public function process(
        mixed $data,
        Operation $operation,
        array $uriVariables = [],
        array $context = [],
    ): mixed {
        if (!$data instanceof TreasureHuntAttempt) {
            throw new \LogicException('Unexpected data type.');
        }

        $user = $this->security->getUser();

        if (!$user instanceof User) {
            throw new AccessDeniedException();
        }

        $playerGroup = $data->getPlayerGroup();

        if (null !== $playerGroup
            && $playerGroup->getOwner() !== $user
            && !$playerGroup->getPlayers()->contains($user)
        ) {
            throw new AccessDeniedHttpException('Vous ne faites pas partie de ce groupe de joueurs.');
        }

        $data->setPlayer($user);
        $data->setStartedAt(new \DateTimeImmutable());
        $data->setStatus('IN_PROGRESS');

        return $this->persistProcessor->process(
            $data,
            $operation,
            $uriVariables,
            $context
        );
    }
}
