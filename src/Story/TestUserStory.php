<?php

namespace App\Story;

use App\DataFixtures\TreasureHuntFixtures;
use App\Factory\ReviewFactory;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\Persistence\flush_after;

final class TestUserStory extends Story
{
    public function build(): void
    {
        $testUser = UserFactory::createOne([
            'firstname' => 'test',
            'lastname' => 'test',
            'email' => 'test@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $testUser2 = UserFactory::createOne([
            'firstname' => 'test2',
            'lastname' => 'test2',
            'email' => 'test2@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $testUser3 = UserFactory::createOne([
            'firstname' => 'test3',
            'lastname' => 'test3',
            'email' => 'test3@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $testTeam = TeamFactory::createOne([
            'name' => 'test Team',
            'owner' => $testUser,
            'teamates' => [
                $testUser2,
                $testUser3,
                $testUser,
            ],
        ]);
        $testTeam2 = TeamFactory::createOne([
            'name' => 'test Team 2',
            'owner' => $testUser2,
            'teamates' => [
                $testUser,
            ],
        ]);

        $hunt1 = TreasureHuntFactory::createOne([
            'title' => 'test Hunt 1',
            'description' => 'Une chasse pleine de défis et de découvertes. test 1',
            'createdBy' => $testTeam,
        ]);
        $hunt2 = TreasureHuntFactory::createOne([
            'title' => 'test Hunt 2',
            'description' => 'Une chasse pleine de défis et de découvertes. test 2',
            'createdBy' => $testTeam,
        ]);
        $hunt3 = TreasureHuntFactory::createOne([
            'title' => 'test Hunt 3',
            'description' => 'Une chasse pleine de défis et de découvertes. test 3',
            'createdBy' => $testTeam2,
        ]);
        TreasureHuntFixtures::addRiddlesToHunt($hunt1);
        TreasureHuntFixtures::addRiddlesToHunt($hunt2);
        TreasureHuntFixtures::addRiddlesToHunt($hunt3);
        $reviewers = UserFactory::createMany(40);
        flush_after(function () use ($reviewers, $hunt1) {
            foreach ($reviewers as $reviewer) {
                ReviewFactory::createOne([
                    'reviewer' => $reviewer,
                    'treasureHunts' => $hunt1,
                ]);
            }
        });
    }
}
