<?php

namespace App\State;

use ApiPlatform\Metadata\Operation;
use ApiPlatform\State\ProcessorInterface;
use App\Entity\Review;
use App\Entity\User;
use App\Repository\TreasureHuntAttemptRepository;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * @implements ProcessorInterface<mixed, Review>
 */
class ReviewCreateProcessor implements ProcessorInterface
{
    /**
     * @param ProcessorInterface<mixed, Review> $persistProcessor
     */
    public function __construct(
        #[Autowire(service: 'api_platform.doctrine.orm.state.persist_processor')]
        private readonly ProcessorInterface $persistProcessor,
        private readonly Security $security,
        private readonly TreasureHuntAttemptRepository $attemptRepository,
    ) {
    }

    public function process(mixed $data, Operation $operation, array $uriVariables = [], array $context = []): Review
    {
        if ($data instanceof Review && null === $data->getReviewer()) {
            $user = $this->security->getUser();
            if ($user instanceof User) {
                $data->setReviewer($user);
            }
        }

        if ($data instanceof Review) {
            $this->denyUnlessHuntCompleted($data);
        }

        return $this->persistProcessor->process($data, $operation, $uriVariables, $context);
    }

    private function denyUnlessHuntCompleted(Review $review): void
    {
        $reviewer = $review->getReviewer();
        $treasureHunt = $review->getTreasureHunts();

        if (null === $reviewer || null === $treasureHunt || !$this->attemptRepository->hasCompletedAttempt($reviewer, $treasureHunt)) {
            throw new AccessDeniedHttpException('Vous devez terminer cette chasse avant de laisser un avis.');
        }
    }
}
