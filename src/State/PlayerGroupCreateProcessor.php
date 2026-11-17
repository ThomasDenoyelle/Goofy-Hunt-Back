<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\PlayerGroup;
use App\Entity\User;
use App\Repository\PlayerGroupRepository;
use Random\RandomException;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * @implements ProcessorInterface<PlayerGroup, PlayerGroup>
 */
final class PlayerGroupCreateProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<PlayerGroup, PlayerGroup> $persistProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private ProcessorInterface $persistProcessor,
        private Security $security,
        private PlayerGroupRepository $playerGroupRepository,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): mixed
    {
        if (null === $data->getId()) {
            /** @var User|null $user */
            $user = $this->security->getUser();

            if ($user && null === $data->getOwner()) {
                $data->setOwner($user);
                $data->addPlayer($user);
            }

            if (!$data->getGroupCode()) {
                $data->setGroupCode($this->generateUniqueCode());
            }
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }

    /**
     * @throws RandomException
     */
    private function generateUniqueCode(): string
    {
        do {
            $code = strtoupper(bin2hex(random_bytes(4)));
        } while (null !== $this->playerGroupRepository->findOneBy(['groupCode' => $code]));

        return $code;
    }
}
