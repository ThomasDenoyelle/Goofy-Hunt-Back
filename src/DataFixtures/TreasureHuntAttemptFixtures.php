<?php

namespace App\DataFixtures;

use App\Factory\TreasureHuntAttemptFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TreasureHuntAttemptFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $anthony = UserFactory::createOne([
            'firstname' => 'Anthony',
            'lastname' => 'Lor',
        ]);

        $thomas = UserFactory::createOne([
            'firstname' => 'Thomas',
            'lastname' => 'Denoyelle',
        ]);

        $treasureHunt = TreasureHuntFactory::createOne();

        TreasureHuntAttemptFactory::createOne([
            'player' => $anthony,
            'totalTime' => 1485,
            'startedAt' => new \DateTimeImmutable(
                '-7 days 14 hours'
            ),
            'completedAt' => new \DateTimeImmutable(
                '-7 days 14 hours + 24 minutes'
            ),
            'status' => 'COMPLETED',
            'treasureHunt' => $treasureHunt,
        ]);

        TreasureHuntAttemptFactory::createOne([
            'player' => $thomas,
            'totalTime' => 1920,
            'startedAt' => new \DateTimeImmutable(
                '-5 days 10 hours'
            ),
            'completedAt' => null,
            'status' => 'PAUSED',
            'treasureHunt' => $treasureHunt,
        ]);

        TreasureHuntAttemptFactory::createMany(50);
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            TreasureHuntFixtures::class,
        ];
    }
}
