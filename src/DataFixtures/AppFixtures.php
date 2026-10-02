<?php

namespace App\DataFixtures;

use App\Story\GoofyTeamStory;
use App\Story\TestUserStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        TestUserStory::load();
        GoofyTeamStory::load();
    }
}
