<?php

namespace App\Story;

use App\DataFixtures\TreasureHuntFixtures;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use Zenstruck\Foundry\Story;

final class GoofyTeamStory extends Story
{
    public function build(): void
    {
        $eliott = UserFactory::createOne([
            'firstname' => 'Eliott',
            'lastname' => 'Betry',
            'email' => 'eliott.betry@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $anthony = UserFactory::createOne([
            'firstname' => 'Anthony',
            'lastname' => 'Lor',
            'email' => 'anthony.lor@example.com',
            'roles' => ['ROLE_USER'],
        ]);
        $awesomeTeam = TeamFactory::createOne([
            'name' => 'Awesome Team',
            'owner' => $eliott,
            'teamates' => [
                $anthony,
                $eliott,
            ],
        ]);

        $betryTeam = TeamFactory::createOne([
            'name' => 'Betry Eliott Team',
            'owner' => $eliott,
            'teamates' => [
                $eliott,
                $anthony,
            ],
        ]);

        $goofyTeam = TeamFactory::createOne([
            'name' => 'Les Goofys',
            'owner' => $anthony,
            'teamates' => [
                $eliott,
                $anthony,
            ],
        ]);

        $hunt = TreasureHuntFactory::createOne([
            'title' => 'Crazy Hunt',
            'description' => 'Une chasse pleine de défis et de découvertes.',
            'createdBy' => $awesomeTeam,
        ]);

        TreasureHuntFixtures::addRiddlesToHunt($hunt);

        $hunt2 = TreasureHuntFactory::createOne([
            'title' => 'Fantastic Hunt',
            'description' => 'Une aventure étrange à travers la ville.',
            'createdBy' => $betryTeam,
        ]);

        TreasureHuntFixtures::addRiddlesToHunt($hunt2);

        $hunt3 = TreasureHuntFactory::createOne([
            'title' => 'Hunt de Reims',
            'description' => 'Une chasse complètement goofy dans les rues de Reims.',
            'createdBy' => $goofyTeam,
        ]);

        TreasureHuntFixtures::addRiddlesToHunt($hunt3);
    }
}
