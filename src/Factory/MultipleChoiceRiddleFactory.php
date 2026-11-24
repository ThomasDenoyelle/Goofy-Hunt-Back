<?php

namespace App\Factory;

use App\Entity\MultipleChoiceRiddle;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * @extends PersistentObjectFactory<MultipleChoiceRiddle>
 */
final class MultipleChoiceRiddleFactory extends PersistentObjectFactory
{
    private static int $counter = 0;

    #[\Override]
    public static function class(): string
    {
        return MultipleChoiceRiddle::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'address' => self::faker()->streetAddress(),
            'city' => self::faker()->city(),
            'orderNum' => self::faker()->numberBetween(1, 10),
            'penalityValue' => self::faker()->numberBetween(1, 3),
            'question' => 'Question QCM N°'.++self::$counter,
            'postalCode' => self::faker()->postcode(),
            'placeDescription' => self::faker()->sentence(5),
            'treasureHunt' => lazy(fn () => TreasureHuntFactory::random()),
        ];
    }
}
