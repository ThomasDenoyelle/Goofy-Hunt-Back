<?php

namespace App\DataFixtures;

use App\Factory\ReviewFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;

class ReviewFixtures extends Fixture implements DependentFixtureInterface
{
    private const int REVIEWS_COUNT = 50;

    public function load(ObjectManager $manager): void
    {
        $users = UserFactory::all();
        $hunts = TreasureHuntFactory::all();

        $pairs = [];
        foreach ($users as $user) {
            foreach ($hunts as $hunt) {
                $pairs[] = [$user, $hunt];
            }
        }

        $pairs = faker()->shuffle($pairs);

        foreach (array_slice($pairs, 0, self::REVIEWS_COUNT) as [$user, $hunt]) {
            ReviewFactory::createOne([
                'reviewer' => $user,
                'treasureHunts' => $hunt,
            ]);
        }
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            TreasureHuntFixtures::class,
        ];
    }
}
