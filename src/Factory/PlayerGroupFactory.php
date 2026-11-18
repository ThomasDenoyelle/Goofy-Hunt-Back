<?php

namespace App\Factory;

use App\Entity\PlayerGroup;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<PlayerGroup>
 */
final class PlayerGroupFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return PlayerGroup::class;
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
            'groupCode' => strtoupper(self::faker()->unique()->bothify('??????')),
            'groupName' => self::faker()->words(2, true),
            'owner' => UserFactory::new(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(PlayerGroup $playerGroup): void {})
        ;
    }
}
