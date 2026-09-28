<?php

namespace App\DataFixtures;

use App\Factory\TeamFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class TeamFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $thomas = UserFactory::createOne([
            'firstname' => 'Thomas',
            'lastname' => 'Denoyelle',
            'email' => 'thomas.denoyelle@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $anthony = UserFactory::createOne([
            'firstname' => 'Anthony',
            'lastname' => 'Lor',
            'email' => 'anthony.lor@example.com',
            'roles' => ['ROLE_USER'],
        ]);

        $userRandom = UserFactory::createOne();

        TeamFactory::createOne([
            'name' => 'Awesome Team',
            'owner' => $thomas,
            'teamates' => [
                $anthony,
                $userRandom,
            ],
        ]);

        TeamFactory::createOne([
            'name' => 'Awesome Team',
            'owner' => $anthony,
            'teamates' => [
                $userRandom,
            ],
        ]);

        TeamFactory::createMany(
            15,
            function (): array {
                return [
                    'owner' => UserFactory::random(),
                    'teamates' => UserFactory::randomSet(2),
                ];
            }
        );
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
