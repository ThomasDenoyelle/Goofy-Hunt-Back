<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Factory\JoinTeamRequestFactory;
use App\Factory\TeamFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

use function Zenstruck\Foundry\faker;
use function Zenstruck\Foundry\Persistence\flush_after;

class JoinTeamRequestFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $users = UserFactory::all();

        flush_after(function () use ($users): void {
            foreach (TeamFactory::all() as $team) {
                $members = [$team->getOwner(), ...$team->getTeamates()->toArray()];
                $candidates = array_values(array_filter(
                    $users,
                    fn (User $user) => !in_array($user, $members, true)
                ));

                $requestCount = min(count($candidates), faker()->numberBetween(1, 3));

                foreach (faker()->randomElements($candidates, $requestCount) as $member) {
                    JoinTeamRequestFactory::createOne([
                        'team' => $team,
                        'member' => $member,
                    ]);
                }
            }
        });
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            TeamFixtures::class,
            AppFixtures::class,
        ];
    }
}
