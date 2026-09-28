<?php

namespace App\Factory;

use App\Entity\TreasureHuntAttempt;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<TreasureHuntAttempt>
 */
final class TreasureHuntAttemptFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
    }

    #[\Override]
    public static function class(): string
    {
        return TreasureHuntAttempt::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'startedAt' => self::faker()->dateTimeBetween(
                '-6 months',
                'now'
            ),
            'completedAt' => null,
            'totalTime' => self::faker()->randomFloat(1, 5000),
            'player' => UserFactory::random(),
            'status' => self::faker()->randomElement(['IN_PROGRESS', 'PAUSED', 'COMPLETED']),
            'treasureHunt' => TreasureHuntFactory::random(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(TreasureHuntAttempt $treasureHuntAttempt): void {})
        ;
    }
}
