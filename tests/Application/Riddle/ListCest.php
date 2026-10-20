<?php

declare(strict_types=1);

namespace App\Tests\Application\Riddle;

use App\Entity\Riddle;
use App\Entity\Team;
use App\Entity\TreasureHunt;
use App\Entity\User;
use App\Factory\MultipleChoiceRiddleFactory;
use App\Factory\QrCodeRiddleFactory;
use App\Factory\TeamFactory;
use App\Factory\TextFieldRiddleFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class ListCest
{
    public function _before(ApplicationTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.User::class)->execute();
        $em->createQuery('DELETE FROM '.TreasureHunt::class)->execute();
        $em->createQuery('DELETE FROM '.Team::class)->execute();
        $em->createQuery('DELETE FROM '.Riddle::class)->execute();

        $em->clear();
    }

    public function showTreasureHuntWithNoRiddle(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'email' => 'user@user.com',
            'password' => $plainPassword,
        ]);

        $team = TeamFactory::createOne([
            'name' => 'Team Test',
            'teamates' => [$user],
        ]);

        $treasureHunt = TreasureHuntFactory::createOne([
            'createdBy' => $team,
        ]);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_treasure_hunt');
        $I->seeResponseCodeIs(200);
        $I->click('a:has(.fa-pen-to-square)');
        $I->seeCurrentRouteIs('app_treasure_hunt_edit');

        $I->see($treasureHunt->getTitle());
        $I->seeNumberOfElements('.list-row', 0);
    }

    public function showTreasureHuntWithThreeRiddles(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'email' => 'user@user.com',
            'password' => $plainPassword,
        ]);

        $team = TeamFactory::createOne([
            'name' => 'Team Test',
            'teamates' => [$user],
        ]);

        $treasureHunt = TreasureHuntFactory::createOne([
            'createdBy' => $team,
        ]);

        QrCodeRiddleFactory::createOne([
            'treasureHunt' => $treasureHunt,
        ]);
        MultipleChoiceRiddleFactory::createOne([
            'treasureHunt' => $treasureHunt,
        ]);
        TextFieldRiddleFactory::createOne([
            'treasureHunt' => $treasureHunt,
        ]);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_treasure_hunt');
        $I->seeResponseCodeIs(200);
        $I->click('a:has(.fa-pen-to-square)');
        $I->seeCurrentRouteIs('app_treasure_hunt_edit');

        $I->see($treasureHunt->getTitle());
        $I->assertCount(3, $treasureHunt->getRiddles());
    }
}
