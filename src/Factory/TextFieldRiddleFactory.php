<?php

namespace App\Factory;

use App\Entity\TextFieldRiddle;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * @extends PersistentObjectFactory<TextFieldRiddle>
 */
final class TextFieldRiddleFactory extends PersistentObjectFactory
{
    private static int $counter = 0;

    #[\Override]
    public static function class(): string
    {
        return TextFieldRiddle::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'address' => self::faker()->streetAddress(),
            'city' => self::faker()->city(),
            'orderNum' => self::faker()->numberBetween(1, 10),
            'penalityValue' => self::faker()->numberBetween(1, 3),
            'postalCode' => self::faker()->postcode(),
            'answer' => 'réponse',
            'question' => 'Question TEXTE N°'.++self::$counter,
            'placeDescription' => self::faker()->sentence(5),
            'treasureHunt' => lazy(fn () => TreasureHuntFactory::random()),
        ];
    }
}
