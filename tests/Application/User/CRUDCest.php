<?php

declare(strict_types=1);

namespace App\Tests\Application\User;

use App\Entity\User;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class CRUDCest
{
    public function _before(ApplicationTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.User::class)->execute();
        $em->clear();
    }

    public function showUserMeProfile(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'John@Doe.com',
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

        $I->amOnRoute('app_user_me');
        $I->see('VOTRE PLATYPUS PROFIL');

        $I->seeElement('input', ['value' => 'John']);
        $I->seeElement('input', ['value' => 'Doe']);
        $I->seeElement('input', ['value' => 'John@Doe.com']);

        $I->see('MODIFIER', 'a.btn-primary');
        $I->see('SUPPRIMER', 'button.btn-error');
    }
}
