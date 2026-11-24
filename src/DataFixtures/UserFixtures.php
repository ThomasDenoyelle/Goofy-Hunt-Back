<?php

namespace App\DataFixtures;

use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\Persistence\flush_after;

class UserFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        flush_after(function (): void {
            UserFactory::createOne([
                'email' => 'user@user.com',
                'firstname' => 'platypus',
                'lastname' => 'user',
                'roles' => ['ROLE_USER'],
            ]);

            UserFactory::createOne([
                'email' => 'admin@admin.com',
                'firstname' => 'platypus',
                'lastname' => 'admin',
                'roles' => ['ROLE_ADMIN'],
            ]);

            UserFactory::createMany(60);
        });
    }
}
