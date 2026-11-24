<?php

namespace App\Factory;

use App\Entity\QrCodeRiddle;
use Symfony\Component\Uid\Ulid;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * @extends PersistentObjectFactory<QrCodeRiddle>
 */
final class QrCodeRiddleFactory extends PersistentObjectFactory
{
    private static int $counter = 0;

    #[\Override]
    public static function class(): string
    {
        return QrCodeRiddle::class;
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
            'qrCodeValue' => Ulid::generate(),
            'question' => 'Question QR CODE N°'.++self::$counter,
            'placeDescription' => self::faker()->sentence(5),
            'treasureHunt' => lazy(fn () => TreasureHuntFactory::random()),
        ];
    }
}
