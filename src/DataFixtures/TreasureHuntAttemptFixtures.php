<?php

namespace App\DataFixtures;

use App\Story\AttemptStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TreasureHuntAttemptFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        AttemptStory::load();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            PlayerGroupFixtures::class,
            TreasureHuntFixtures::class,
            AppFixtures::class,
        ];
    }
}
