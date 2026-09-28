<?php

namespace App\DataFixtures;

use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TreasureHuntFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $awesomeTeam = TeamFactory::createOne([
            'name' => 'Awesome Team',
        ]);

        $betryTeam = TeamFactory::createOne([
            'name' => 'Betry Eliott Team',
        ]);

        $goofyTeam = TeamFactory::createOne([
            'name' => 'Les Goofys',
        ]);

        TreasureHuntFactory::createOne([
            'title' => 'Crazy Hunt',
            'description' => 'Une chasse pleine de défis et de découvertes.',
            'createdBy' => $awesomeTeam,
        ]);

        TreasureHuntFactory::createOne([
            'title' => 'Fantastic Hunt',
            'description' => 'Une aventure étrange à travers la ville.',
            'createdBy' => $betryTeam,
        ]);

        TreasureHuntFactory::createOne([
            'title' => 'Hunt de Reims',
            'description' => 'Une chasse complètement goofy dans les rues de Reims.',
            'createdBy' => $goofyTeam,
        ]);

        TreasureHuntFactory::createMany(
            30,
            function (): array {
                return [
                    'createdBy' => TeamFactory::random(),
                ];
            }
        );
    }

    public function getDependencies(): array
    {
        return [
            TeamFixtures::class,
        ];
    }
}
