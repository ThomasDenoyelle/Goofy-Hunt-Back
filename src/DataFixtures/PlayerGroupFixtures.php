<?php

namespace App\DataFixtures;

use App\Factory\PlayerGroupFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class PlayerGroupFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $owner1 = UserFactory::createOne([
            'firstname' => 'Pierre',
            'lastname' => 'Dupont',
            'email' => 'pierre.dupont@example.com',
            'roles' => ['ROLE_USER'],
        ]);

        $player1 = UserFactory::createOne();
        $player2 = UserFactory::createOne();

        PlayerGroupFactory::createOne([
            'groupName' => 'Les Explorateurs',
            'owner' => $owner1,
            'players' => [$owner1, $player1, $player2],
        ]);

        $owner2 = UserFactory::createOne([
            'firstname' => 'Jean',
            'lastname' => 'Christophe',
            'email' => 'jean.christophe@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $player3 = UserFactory::createOne();

        PlayerGroupFactory::createOne([
            'groupName' => 'Les Aventuriers',
            'owner' => $owner2,
            'players' => [$owner2, $player2, $player3],
        ]);

        $owner3 = UserFactory::createOne();

        PlayerGroupFactory::createOne([
            'groupName' => 'Les Ornithorynques',
            'owner' => $owner3,
            'players' => [$owner3],
        ]);

        $extraUsers = UserFactory::createMany(20);

        $availableUsers = array_merge(
            [$owner1, $owner2, $owner3, $player1, $player2, $player3],
            $extraUsers
        );

        $owners = [$owner1, $owner2, $owner3];

        for ($i = 0; $i < 15; ++$i) {
            $owner = $owners[array_rand($owners)];

            $playerCount = rand(1, 6);

            $candidates = array_values(array_filter(
                $availableUsers,
                fn ($user) => $user !== $owner
            ));

            shuffle($candidates);

            $players = array_merge(
                [$owner],
                array_slice($candidates, 0, $playerCount - 1)
            );

            PlayerGroupFactory::createOne([
                'owner' => $owner,
                'players' => $players,
            ]);
        }
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
