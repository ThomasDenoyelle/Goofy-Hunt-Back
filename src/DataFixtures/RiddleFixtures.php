<?php

namespace App\DataFixtures;

use App\Factory\TreasureHuntFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class RiddleFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        TreasureHuntFactory::createMany(12);
    }

    public function getDependencies(): array
    {
        return [
            TreasureHuntFixtures::class,
        ];
    }
}
