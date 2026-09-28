<?php

namespace App\Factory;

use App\Entity\Riddle;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Riddle>
 */
final class RiddleFactory extends PersistentObjectFactory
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
        return Riddle::class;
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
            'address' => self::faker()->address(),
            'city' => self::faker()->city(),
            'orderNum' => self::faker()->unique()->randomNumber(),
            'penalityValue' => self::faker()->randomNumber(),
            'postalCode' => self::faker()->numerify('#####'),
            'placeDescription' => self::faker()->paragraph(
                self::faker()->numberBetween(2, 4)
            ),
            'question' => 'Question N°'.self::faker()->randomNumber(),
            'treasureHunt' => TreasureHuntFactory::createOne(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Riddle $riddle): void {})
        ;
    }
}
