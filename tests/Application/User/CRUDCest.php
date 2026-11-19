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
            'email' => 'john@doe.com',
            'password' => $plainPassword,
        ]);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->seeCurrentRouteIs('app_landing');
        $I->seeResponseCodeIs(200);

        $I->amOnRoute('app_user_me');
        $I->see('VOTRE PLATYPUS PROFIL');

        $I->seeElement('input', ['value' => 'John']);
        $I->seeElement('input', ['value' => 'Doe']);
        $I->seeElement('input', ['value' => 'john@doe.com']);

        $I->see('MODIFIER', 'a.btn-primary');
        $I->see('SUPPRIMER', 'button.btn-error');
    }

    public function updateUserProfile(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john@doe.com',
            'password' => $plainPassword,
        ]);

        $I->amOnRoute('app_login');
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_user_edit', ['user' => $user->getId()]);
        $I->seeResponseCodeIs(200);

        $I->seeElement('form#user-edit-form');

        $I->submitForm('#user-edit-form', [
            'user[firstname]' => 'Jane',
            'user[lastname]' => 'Smith',
            'user[email]' => 'jane@smith.com',
            'user[plainPassword][first]' => 'test',
            'user[plainPassword][second]' => 'test',
        ]);

        $I->seeResponseCodeIs(200);
        $I->seeCurrentRouteIs('app_user_me');

        $I->seeElement('input', ['value' => 'Jane']);
        $I->seeElement('input', ['value' => 'Smith']);
        $I->seeElement('input', ['value' => 'jane@smith.com']);
    }

    public function deleteUser(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john@doe.com',
            'password' => $plainPassword,
        ]);

        $I->amOnRoute('app_login');
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_user_me');
        $I->seeResponseCodeIs(200);

        $I->see('SUPPRIMER', 'button.btn-error');
        $I->submitForm(sprintf('form[action$="/user/%d/delete"]', $user->getId()), []);
        $I->seeResponseCodeIs(200);

        $I->seeCurrentRouteIs('app_login');
    }

    public function showUserProfile(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john@doe.com',
            'password' => $plainPassword,
        ]);

        $I->amOnRoute('app_login');
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $user2 = UserFactory::createOne([
            'firstname' => 'Anne',
            'lastname' => 'Marie',
            'email' => 'amme@marie.com',
            'password' => $plainPassword,
        ]);

        $I->amOnRoute('app_user_list');
        $I->seeResponseCodeIs(200);

        $I->see('Anne');
        $I->see('MARIE');

        $I->click('Voir le profil', 'li.list-row:contains("Anne")');

        $I->seeCurrentRouteIs('app_user_show', ['user' => strval($user2->getId())]);
        $I->seeResponseCodeIs(200);

        $I->see('PROFIL DE ANNE MARIE');
        $I->dontSee('SUPPRIMER');
        $I->dontSee('MODIFIER');
    }
}
