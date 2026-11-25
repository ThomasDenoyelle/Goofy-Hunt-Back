<?php

namespace App\Factory;

use App\Entity\TreasureHuntAttempt;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * @extends PersistentObjectFactory<TreasureHuntAttempt>
 */
final class TreasureHuntAttemptFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return TreasureHuntAttempt::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'startedAt' => \DateTimeImmutable::createFromMutable(
                self::faker()->dateTimeBetween('-6 months', 'now')
            ),
            'completedAt' => null,
            'totalTime' => self::faker()->randomFloat(1, 300, 5000),
            'player' => lazy(fn () => UserFactory::random()),
            'status' => self::faker()->randomElement(['IN_PROGRESS', 'PAUSED', 'COMPLETED']),
            'treasureHunt' => lazy(fn () => TreasureHuntFactory::random()),
        ];
    }
}
