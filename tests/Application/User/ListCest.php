<?php

declare(strict_types=1);

namespace App\Tests\Application\User;

use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class ListCest
{
    public function _before(ApplicationTester $I): void
    {
        // Code here will be executed before each test function.
    }

    public function showOneUserList(ApplicationTester $I): void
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

        $I->seeCurrentRouteIs('app_home');
        $I->seeResponseCodeIs(200);

        $I->amOnRoute('app_user_list');
        $I->seeResponseCodeIs(200);

        $I->see('Utilisateurs inscrits (1)');
        $I->dontSeeElement('.pagination');
    }
}
