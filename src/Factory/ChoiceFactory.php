<?php

namespace App\Factory;

use App\Entity\Choice;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Choice>
 */
final class ChoiceFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Choice::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'isTrue' => self::faker()->boolean(),
            'label' => self::faker()->text(100),
            'riddle' => MultipleChoiceRiddleFactory::createOne(),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Choice $choice): void {})
        ;
    }
}
