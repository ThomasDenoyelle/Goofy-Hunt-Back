<?php

namespace App\DataFixtures;

use App\Factory\ChoiceFactory;
use App\Factory\MultipleChoiceRiddleFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ChoiceFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $riddles = MultipleChoiceRiddleFactory::all();

        foreach ($riddles as $riddle) {
            ChoiceFactory::createMany(3, [
                'isTrue' => false,
                'riddle' => $riddle,
            ]);

            ChoiceFactory::createOne([
                'isTrue' => true,
                'riddle' => $riddle,
            ]);
        }
    }

    public function getDependencies(): array
    {
        return [
            MultipleChoiceRiddleFixtures::class,
        ];
    }
}
