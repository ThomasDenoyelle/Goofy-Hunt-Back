<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

use function Zenstruck\Foundry\Persistence\flush_after;

class UserFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher,
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        $player = new User();
        $player->setEmail('user@user.com');
        $player->setFirstname('platypus');
        $player->setLastname('user');
        $player->setRoles(['ROLE_USER']);
        $player->setPassword($this->passwordHasher->hashPassword($player, 'test'));
        $player->setIsVerified(true);
        $manager->persist($player);

        $admin = new User();
        $admin->setEmail('admin@admin.com');
        $admin->setFirstname('platypus');
        $admin->setLastname('admin');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'test'));
        $admin->setIsVerified(true);
        $manager->persist($admin);

        $manager->flush();

        flush_after(function () {
            UserFactory::createMany(50);
        });
    }
}
