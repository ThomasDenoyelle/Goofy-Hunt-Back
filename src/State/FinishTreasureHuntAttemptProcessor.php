<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\TreasureHuntAttempt;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\Security\Core\Exception\AccessDeniedException;

/**
 * @implements ProcessorInterface<mixed, TreasureHuntAttempt>
 */
class FinishTreasureHuntAttemptProcessor implements ProcessorInterface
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

    public function process(
        mixed $data,
        Operation $operation,
        array $uriVariables = [],
        array $context = [],
    ): mixed {
        if (!$data instanceof TreasureHuntAttempt) {
            throw new \LogicException('Tentative invalide.');
        }

        $user = $this->security->getUser();

        if (
            !$user instanceof User
            || $data->getPlayer()?->getId() !== $user->getId()
        ) {
            throw new AccessDeniedException();
        }

        if (!in_array($data->getStatus(), ['IN_PROGRESS', 'PAUSED'], true)) {
            throw new BadRequestHttpException('Cette tentative ne peut pas être terminée.');
        }

        if (null === $data->getTotalTime() || $data->getTotalTime() < 0) {
            throw new BadRequestHttpException('Le temps total est invalide.');
        }

        $data->setStatus('COMPLETED');
        $data->setCompletedAt(new \DateTimeImmutable());

        return $this->persistProcessor->process(
            $data,
            $operation,
            $uriVariables,
            $context
        );
    }
}
