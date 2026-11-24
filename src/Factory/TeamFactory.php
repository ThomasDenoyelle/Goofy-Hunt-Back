<?php

namespace App\Factory;

use App\Entity\Team;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * @extends PersistentObjectFactory<Team>
 */
final class TeamFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Team::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'name' => 'Team'.self::faker()->unique()->company(),
            'owner' => lazy(fn () => UserFactory::random()),
        ];
    }
}
