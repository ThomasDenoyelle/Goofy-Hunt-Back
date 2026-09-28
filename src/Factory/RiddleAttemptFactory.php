<?php

namespace App\Factory;

use App\Entity\RiddleAttempt;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<RiddleAttempt>
 */
final class RiddleAttemptFactory extends PersistentObjectFactory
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
        return RiddleAttempt::class;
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
            'isValid' => self::faker()->boolean(),
            'startedAt' => \DateTimeImmutable::createFromMutable(self::faker()->dateTime()),
            'treasureHuntAttempt' => TreasureHuntAttemptFactory::createOne(),
            'riddle' => self::faker()->randomElement([
                QrCodeRiddleFactory::random(),
                TextFieldRiddleFactory::random(),
                MultipleChoiceRiddleFactory::random(),
            ]),
            'answer' => self::faker()->sentence(8),
            'solvingTime' => self::faker()->randomFloat(),
            'finishedAt' => null,
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(RiddleAttempt $riddleAttempt): void {})
        ;
    }
}
