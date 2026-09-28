<?php

namespace App\DataFixtures;

use App\Factory\MultipleChoiceRiddleFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class MultipleChoiceRiddleFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        MultipleChoiceRiddleFactory::createMany(10);
    }

    public function getDependencies(): array
    {
        return [
            TreasureHuntFixtures::class,
        ];
    }
}
