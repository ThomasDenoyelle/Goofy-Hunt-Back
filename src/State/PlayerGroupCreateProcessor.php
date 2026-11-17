<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\PlayerGroup;
use App\Entity\User;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * @implements ProcessorInterface<PlayerGroup, PlayerGroup>
 */
final readonly class PlayerGroupCreateProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<PlayerGroup, PlayerGroup> $persistProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
        private Security $security,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if (null === $data->getId()) {
            /** @var User $user */
            $user = $this->security->getUser();

            $data->setOwner($user);
            $data->addPlayer($user);
            $data->setGroupCode(strtoupper(bin2hex(random_bytes(4))));
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }
}
