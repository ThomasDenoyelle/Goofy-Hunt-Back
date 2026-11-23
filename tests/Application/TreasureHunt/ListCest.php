<?php

declare(strict_types=1);

namespace App\Tests\Application\TreasureHunt;

use App\Entity\Team;
use App\Entity\TreasureHunt;
use App\Entity\User;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntAttemptFactory;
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

        $em->clear();
    }

    public function showEmptyListOfHunts(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'email' => 'user@user.com',
            'password' => $plainPassword,
        ]);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_treasure_hunt');
        $I->seeResponseCodeIs(200);

        $I->see('Aucune Goofy Hunt trouvée.');
    }

    public function showTwentyOneTreasureHuntsWithPagination(ApplicationTester $I): void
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

        TreasureHuntFactory::createMany(21, [
            'createdBy' => $team,
        ]);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->seeCurrentRouteIs('app_landing');
        $I->seeResponseCodeIs(200);

        $I->amOnRoute('app_treasure_hunt');
        $I->seeResponseCodeIs(200);

        $I->seeNumberOfElements('ul.list .list-row', 10);
        $I->see('3', '.pagination, .join-item');
    }

    public function showOneTreasureHuntWithResults(ApplicationTester $I): void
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

        TreasureHuntFactory::createOne([
            'title' => 'Goofy Treasure Hunt',
            'createdBy' => $team,
        ]);

        TreasureHuntAttemptFactory::createMany(2, [
            'status' => 'COMPLETED',
        ]);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->seeCurrentRouteIs('app_landing');
        $I->seeResponseCodeIs(200);

        $I->amOnRoute('app_treasure_hunt');
        $I->seeResponseCodeIs(200);

        $I->see('Goofy Treasure Hunt', 'a');
        $I->see('2 résultats', '.btn');
    }
}
