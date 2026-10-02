<?php

namespace App\DataFixtures;

use App\Story\CustomUserStory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        CustomUserStory::load();
    }
}
