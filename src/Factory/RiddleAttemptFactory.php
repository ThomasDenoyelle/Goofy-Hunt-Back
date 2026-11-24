<?php

namespace App\Factory;

use App\Entity\RiddleAttempt;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

/**
 * @extends PersistentObjectFactory<RiddleAttempt>
 */
final class RiddleAttemptFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return RiddleAttempt::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'isValid' => self::faker()->boolean(),
            'startedAt' => \DateTimeImmutable::createFromMutable(self::faker()->dateTimeBetween('-6 months', 'now')),
            'treasureHuntAttempt' => lazy(fn () => TreasureHuntAttemptFactory::random()),
            'riddle' => lazy(fn () => self::faker()->randomElement([
                QrCodeRiddleFactory::random(),
                TextFieldRiddleFactory::random(),
                MultipleChoiceRiddleFactory::random(),
            ])),
            'answer' => self::faker()->word(),
            'solvingTime' => self::faker()->randomFloat(2, 0, 300),
            'finishedAt' => null,
        ];
    }
}
