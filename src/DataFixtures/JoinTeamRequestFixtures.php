<?php

namespace App\DataFixtures;

use App\Factory\JoinTeamRequestFactory;
use App\Factory\TeamFactory;
use App\Factory\UserFactory;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class JoinTeamRequestFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $minRequest = 1;
        $maxRequest = 3;
        foreach (TeamFactory::all() as $team) {
            $i = 0;
            $requestsNum = rand($minRequest, $maxRequest);
            while ($i < $requestsNum) {
                $member = UserFactory::random();
                if (!in_array($member, (array) $team->getTeamates()) && $member !== $team->getOwner()) {
                    $jtr = JoinTeamRequestFactory::createOne([
                        'team' => $team,
                        'member' => $member,
                    ]);
                    $manager->persist($jtr);
                    ++$i;
                }
            }
        }
        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            TeamFixtures::class,
        ];
    }
}
