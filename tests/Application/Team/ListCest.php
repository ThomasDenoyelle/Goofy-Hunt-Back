<?php

declare(strict_types=1);

namespace App\Tests\Application\Team;

use App\Entity\Team;
use App\Entity\User;
use App\Factory\TeamFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class ListCest
{
    public function _before(ApplicationTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.User::class)->execute();
        $em->createQuery('DELETE FROM '.Team::class)->execute();
        $em->clear();
    }

    public function showEmptyListOfTeam(ApplicationTester $I): void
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

        $I->amOnRoute('app_team_list');
        $I->seeResponseCodeIs(200);

        $I->see('Aucune équipe trouvée.');
    }

    public function showTwentyOneTeamsWithPagination(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'email' => 'user@user.com',
            'password' => $plainPassword,
        ]);

        TeamFactory::createMany(21);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->seeCurrentRouteIs('app_landing');
        $I->seeResponseCodeIs(200);

        $I->amOnRoute('app_team_list');
        $I->seeResponseCodeIs(200);
        $I->see('1', '.pagination, .join-item');
        $I->seeNumberOfElements('div.tab-content:first-of-type ul .list-row', 10);
        $I->see('3', '.pagination, .join-item');
    }
}
