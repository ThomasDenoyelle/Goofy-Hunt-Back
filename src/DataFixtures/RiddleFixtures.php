<?php

namespace App\DataFixtures;

use App\Factory\MultipleChoiceRiddleFactory;
use App\Factory\QrCodeRiddleFactory;
use App\Factory\TextFieldRiddleFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class RiddleFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        MultipleChoiceRiddleFactory::createMany(10);
        QrCodeRiddleFactory::createMany(10);
        TextFieldRiddleFactory::createMany(10);
    }

    public function getDependencies(): array
    {
        return [
            TreasureHuntFixtures::class,
        ];
    }
}
