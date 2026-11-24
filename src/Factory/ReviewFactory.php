<?php

namespace App\Factory;

use App\Entity\Review;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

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
            'rating' => (float) self::faker()->numberBetween(1, 5),
            'comment' => self::faker()->sentence(7),
            'reviewDate' => self::faker()->dateTimeBetween('-6 months', 'now'),
            'reviewer' => lazy(fn () => UserFactory::random()),
            'treasureHunts' => lazy(fn () => TreasureHuntFactory::random()),
        ];
    }
}
