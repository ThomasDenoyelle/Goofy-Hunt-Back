<?php

namespace App\Factory;

use App\Entity\MultipleChoiceRiddle;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<MultipleChoiceRiddle>
 */
final class MultipleChoiceRiddleFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return MultipleChoiceRiddle::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $penality = self::faker()->randomNumber(1);
        $penality = $penality * 5 / 10;
        $count = self::count();

        return [
            'address' => self::faker()->address(),
            'city' => self::faker()->city(),
            'orderNum' => self::faker()->numberBetween(1, 10),
            'penalityValue' => $penality,
            'postalCode' => self::faker()->numerify('#####'),
            'question' => 'Question QCM N°'.($count + 1),
            'placeDescription' => self::faker()->paragraph(2),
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
            // ->afterInstantiate(function(MultipleChoiceRiddle $multipleChoiceRiddle): void {})
        ;
    }
}
