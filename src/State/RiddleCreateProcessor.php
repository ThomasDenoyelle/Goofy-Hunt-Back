<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Riddle;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

/**
 * @implements ProcessorInterface<mixed, Riddle>
 */
class RiddleCreateProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<mixed, Riddle> $persistProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private readonly ProcessorInterface $persistProcessor,
        private readonly Security $security,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Riddle
    {
        if (!$data instanceof Riddle) {
            return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
        }

        $user = $this->security->getUser();
        if (!$user instanceof User) {
            throw new AccessDeniedHttpException('You must be logged in to create a riddle.');
        }

        $treasureHunt = $data->getTreasureHunt();
        if (null === $treasureHunt) {
            throw new BadRequestHttpException('A riddle must be attached to a treasure hunt.');
        }

        $team = $treasureHunt->getCreatedBy();
        if (null === $team) {
            throw new AccessDeniedHttpException('The parent treasure hunt does not have a valid creating team.');
        }

        $isOwner = ($team->getOwner() && $team->getOwner()->getId() === $user->getId());
        $isTeammate = $team->getTeamates()->contains($user);

        if (!$isOwner && !$isTeammate && !$this->security->isGranted('ROLE_ADMIN')) {
            throw new AccessDeniedHttpException('You do not have the rights to add a riddle to this treasure hunt.');
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
