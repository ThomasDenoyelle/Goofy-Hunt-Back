<?php

namespace App\DataFixtures;

use App\Factory\TeamFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;
use function Zenstruck\Foundry\Persistence\flush_after;

class TeamFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $users = UserFactory::all();

        flush_after(function () use ($users): void {
            $thomas = UserFactory::createOne([
                'firstname' => 'Thomas',
                'lastname' => 'Denoyelle',
                'email' => 'thomas.denoyelle@example.com',
                'roles' => ['ROLE_USER'],
            ]);

            TeamFactory::createOne([
                'name' => 'Awesome Team',
                'owner' => $thomas,
                'teamates' => [faker()->randomElement($users)],
            ]);

            for ($i = 0; $i < 15; ++$i) {
                $members = faker()->randomElements($users, 3);

                TeamFactory::createOne([
                    'owner' => array_shift($members),
                    'teamates' => $members,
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
