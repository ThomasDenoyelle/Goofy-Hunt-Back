<?php

namespace App\Factory;

use App\Entity\TextFieldRiddle;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<TextFieldRiddle>
 */
final class TextFieldRiddleFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return TextFieldRiddle::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        $penality = self::faker()->randomNumber(1);
        $penality = $penality * 5 / 10;
        $count = TextFieldRiddleFactory::count();

        return [
            'address' => self::faker()->address(),
            'city' => self::faker()->city(),
            'orderNum' => self::faker()->numberBetween(1, 10),
            'penalityValue' => $penality,
            'postalCode' => self::faker()->numerify('#####'),
            'answer' => self::faker()->text(),
            'question' => 'Question Texte Libre N°'.($count + 1),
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
            // ->afterInstantiate(function(TextFieldRiddle $textFieldRiddle): void {})
        ;
    }
}
