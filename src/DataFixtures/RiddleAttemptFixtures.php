<?php

namespace App\DataFixtures;

use App\Factory\RiddleAttemptFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class RiddleAttemptFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        RiddleAttemptFactory::createMany(20);
    }

    public function getDependencies(): array
    {
        return [
            TreasureHuntAttemptFixtures::class,
            RiddleFixtures::class,
        ];
    }
}
