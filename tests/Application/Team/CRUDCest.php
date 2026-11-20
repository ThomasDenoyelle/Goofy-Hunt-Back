<?php

declare(strict_types=1);

namespace App\Tests\Application\Team;

use App\Entity\Team;
use App\Entity\User;
use App\Factory\TeamFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class CRUDCest
{
    public function _before(ApplicationTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.User::class)->execute();
        $em->createQuery('DELETE FROM '.Team::class)->execute();
        $em->clear();
    }

    public function showTeam(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john@doe.com',
            'password' => $plainPassword,
        ]);

        $user2 = UserFactory::createOne([
            'firstname' => 'Anne',
            'lastname' => 'Marie',
            'email' => 'amme@marie.com',
            'password' => $plainPassword,
        ]);

        $team = TeamFactory::createOne([
            'name' => 'Team Test',
            'owner' => $user2,
        ]);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_team_list');
        $I->seeResponseCodeIs(200);

        $I->click('Détails', sprintf('//li[contains(@class, "list-row")][contains(., "%s")]', $team->getName()));

        $I->see(strtoupper($team->getName()), 'h1');
        $I->see('Anne MARIE');
        $I->dontSee('SUPPRIMER');
    }

    public function deleteTeam(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'firstname' => 'John',
            'lastname' => 'Doe',
            'email' => 'john@doe.com',
            'password' => $plainPassword,
        ]);

        $team = TeamFactory::createOne([
            'name' => 'Team Test',
            'owner' => $user,
        ]);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_team_list');
        $I->seeResponseCodeIs(200);

        $I->click('Détails', sprintf('//li[contains(@class, "list-row")][contains(., "%s")]', $team->getName()));
        $I->see('SUPPRIMER', 'button');
        $I->submitForm(sprintf('form[action$="/team/%d/delete"]', $team->getId()), []);
        $I->seeResponseCodeIs(200);
        $I->dontSee($team->getName());
    }

    public function createTeam(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'email' => 'user.team@test.com',
            'password' => $plainPassword,
        ]);

        $I->amOnRoute('app_login');
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_team_list');
        $I->seeResponseCodeIs(200);

        $I->see('Créer une Goofy Team', 'button');
        $I->see('Créer votre Team', 'h1');
        $I->submitForm('form[action$="/team/new"]', [
            'team[name]' => 'Team Test',
        ]);
        $I->seeResponseCodeIs(200);

        $I->seeInRepository(Team::class, [
            'name' => 'Team Test',
        ]);
        $I->see('TEAM TEST');
    }
}
