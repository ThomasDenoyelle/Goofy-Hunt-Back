<?php

namespace App\Factory;

use App\Entity\Review;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Review>
 */
final class ReviewFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Review::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'rating' => self::faker()->randomFloat(1, 1, 5),
            'comment' => self::faker()->sentence(7),
            'reviewDate' => self::faker()->dateTime(),
            'reviewer' => UserFactory::createOne(),
            'treasureHunts' => TreasureHuntFactory::random(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Review $review): void {})
        ;
    }
}
