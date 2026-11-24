<?php

namespace App\Factory;

use App\Entity\TreasureHunt;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * @extends PersistentObjectFactory<TreasureHunt>
 */
final class TreasureHuntFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return TreasureHunt::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'title' => self::faker()->text(100),
            'description' => self::faker()->paragraph(
                self::faker()->numberBetween(2, 4)
            ),
            'createdBy' => lazy(fn () => TeamFactory::random()),
            'createdAt' => \DateTimeImmutable::createFromMutable(
                self::faker()->dateTimeBetween('-1 year', '-1 week')
            ),
        ];
    }
}
