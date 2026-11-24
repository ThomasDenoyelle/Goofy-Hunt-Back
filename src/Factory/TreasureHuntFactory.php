<?php

namespace App\Factory;

use App\Entity\TreasureHunt;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<TreasureHunt>
 */
final class TreasureHuntFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return TreasureHunt::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->text(100),
            'description' => self::faker()->paragraph(
                self::faker()->numberBetween(2, 4)
            ),
            'createdBy' => TeamFactory::random(),
            'createdAt' => \DateTimeImmutable::createFromMutable(
                self::faker()->dateTimeBetween('-1 year')
            ),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(TreasureHunt $treasureHunt): void {})
        ;
    }
}
