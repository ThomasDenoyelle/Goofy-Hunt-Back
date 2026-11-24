<?php

namespace App\Factory;

use App\Entity\Choice;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

use function Zenstruck\Foundry\lazy;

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
            'isTrue' => false,
            'label' => self::faker()->word(),
            'riddle' => lazy(fn () => MultipleChoiceRiddleFactory::random()),
        ];
    }
}
