<?php

namespace App\Factory;

use App\Entity\QrCodeRiddle;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<QrCodeRiddle>
 */
final class QrCodeRiddleFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return QrCodeRiddle::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'address' => self::faker()->address(),
            'city' => self::faker()->city(),
            'orderNum' => self::faker()->numberBetween(1, 10),
            'penalityValue' => self::faker()->randomFloat(),
            'postalCode' => self::faker()->numerify('#####'),
            'qrCodeValue' => self::faker()->text(),
            'question' => 'Question QR CODE N°'.self::faker()->numerify('##'),
            'placeDescription' => self::faker()->paragraph(2),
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
            // ->afterInstantiate(function(QrCodeRiddle $qrCodeRiddle): void {})
        ;
    }
}
