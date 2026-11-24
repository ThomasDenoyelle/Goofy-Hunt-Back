<?php

namespace App\DataFixtures;

use App\Entity\TreasureHuntAttempt;
use App\Factory\ReviewFactory;
use App\Factory\TreasureHuntAttemptFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;
use function Zenstruck\Foundry\Persistence\flush_after;

class ReviewFixtures extends Fixture implements DependentFixtureInterface
{
    private const REVIEW_PROBABILITY = 70;

    public function load(ObjectManager $manager): void
    {
        $reviewed = [];
        foreach (ReviewFactory::all() as $review) {
            $reviewed[$this->key($review->getTreasureHunts()->getId(), $review->getReviewer()->getId())] = true;
        }

        $completedAttempts = TreasureHuntAttemptFactory::findBy(['status' => 'COMPLETED']);
        $huntQualities = [];

        flush_after(function () use ($completedAttempts, &$reviewed, &$huntQualities): void {
            foreach ($completedAttempts as $attempt) {
                $hunt = $attempt->getTreasureHunt();
                $player = $attempt->getPlayer();
                $key = $this->key($hunt->getId(), $player->getId());

                if (isset($reviewed[$key]) || !faker()->boolean(self::REVIEW_PROBABILITY)) {
                    continue;
                }

                $quality = $huntQualities[$hunt->getId()] ??= faker()->randomFloat(1, 1.5, 5);
                $rating = max(1, min(5, (int) round($quality + faker()->randomFloat(1, -1, 1))));

                ReviewFactory::createOne([
                    'treasureHunts' => $hunt,
                    'reviewer' => $player,
                    'rating' => (float) $rating,
                    'reviewDate' => $this->reviewDate($attempt),
                ]);

                $reviewed[$key] = true;
            }
        });
    }

    public function getDependencies(): array
    {
        return [
            TreasureHuntAttemptFixtures::class,
        ];
    }

    private function key(?int $huntId, ?int $userId): string
    {
        return $huntId.'-'.$userId;
    }

    private function reviewDate(TreasureHuntAttempt $attempt): \DateTime
    {
        $completedAt = $attempt->getCompletedAt() ?? new \DateTimeImmutable('-1 week');
        $reviewDate = \DateTime::createFromImmutable($completedAt)
            ->modify(sprintf('+%d days', faker()->numberBetween(0, 7)));

        $now = new \DateTime();

        return $reviewDate > $now ? $now : $reviewDate;
    }
}
