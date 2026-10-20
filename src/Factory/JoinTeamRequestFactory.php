<?php

namespace App\Factory;

use App\Entity\JoinTeamRequest;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<JoinTeamRequest>
 */
final class JoinTeamRequestFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return JoinTeamRequest::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'member' => UserFactory::new(),
            'team' => TeamFactory::new(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(JoinTeamRequest $joinTeamRequest): void {})
        ;
    }
}
