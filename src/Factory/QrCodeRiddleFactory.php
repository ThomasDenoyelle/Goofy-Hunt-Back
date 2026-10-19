<?php

namespace App\Factory;

use App\Entity\QrCodeRiddle;
use Symfony\Component\Uid\Ulid;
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
        $penality = self::faker()->randomNumber(1);
        $penality = $penality * 5 / 10;
        $count = self::count();

        return [
            'address' => self::faker()->streetAddress(),
            'city' => self::faker()->city(),
            'orderNum' => self::faker()->numberBetween(1, 10),
            'penalityValue' => $penality,
            'postalCode' => self::faker()->postcode(),
            'qrCodeValue' => Ulid::generate(),
            'question' => 'Question QR CODE N°'.($count + 1),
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
            // ->afterInstantiate(function(QrCodeRiddle $qrCodeRiddle): void {})
        ;
    }
}
