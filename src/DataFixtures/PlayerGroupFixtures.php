<?php

namespace App\DataFixtures;

use App\Factory\PlayerGroupFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;
use function Zenstruck\Foundry\Persistence\flush_after;

class PlayerGroupFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $users = UserFactory::all();

        flush_after(function () use ($users): void {
            $pierre = UserFactory::createOne([
                'firstname' => 'Pierre',
                'lastname' => 'Dupont',
                'email' => 'pierre.dupont@example.com',
                'roles' => ['ROLE_USER'],
            ]);
            $jean = UserFactory::createOne([
                'firstname' => 'Jean',
                'lastname' => 'Christophe',
                'email' => 'jean.christophe@example.com',
                'roles' => ['ROLE_USER'],
            ]);
            [$player1, $player2, $player3, $owner3] = faker()->randomElements($users, 4);

            PlayerGroupFactory::createOne([
                'groupName' => 'Les Explorateurs',
                'owner' => $pierre,
                'players' => [$pierre, $player1, $player2],
            ]);

            PlayerGroupFactory::createOne([
                'groupName' => 'Les Aventuriers',
                'owner' => $jean,
                'players' => [$jean, $player2, $player3],
            ]);

            PlayerGroupFactory::createOne([
                'groupName' => 'Les Ornithorynques',
                'owner' => $owner3,
                'players' => [$owner3],
            ]);

            for ($i = 0; $i < 50; ++$i) {
                $players = faker()->randomElements($users, faker()->numberBetween(1, 6));

                PlayerGroupFactory::createOne([
                    'owner' => $players[0],
                    'players' => $players,
                ]);
            }
        });
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
        ];
    }
}
