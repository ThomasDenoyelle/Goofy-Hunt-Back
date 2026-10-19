<?php

declare(strict_types=1);

namespace App\Tests\Application\TreasureHunt;

use App\Entity\Team;
use App\Entity\TreasureHunt;
use App\Entity\User;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class CRUDCest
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

    public function editTreasureHunt(ApplicationTester $I): void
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
            'title' => 'Treasure Hunt',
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

        $I->see('Treasure Hunt');
        $I->fillField('h1 .input', 'Nouveau Titre');
        $I->click('button:has(.fa-flag-checkered)');

        $I->seeCurrentRouteIs('app_treasure_hunt');
        $I->see('Nouveau Titre');
    }

    public function deleteTresureHunt(ApplicationTester $I): void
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
            'title' => 'Treasure Hunt',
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
        $I->click('button:has(.fa-trash)');

        $I->click('Confirmer la suppression');
        $I->seeCurrentRouteIs('app_treasure_hunt');
        $I->dontSee('Treasure Hunt');
    }

    public function createTreasureHunt(ApplicationTester $I): void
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

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_treasure_hunt');
        $I->seeResponseCodeIs(200);

        $I->click('Créer une Goofy Hunt');

        $I->click('label[for="treasure_hunt_createdBy_'.$team->getId().'"]');

        $teamId = $team->getId();

        $I->submitForm('form', [
            'treasure_hunt[title]' => 'Nouveau Titre',
            'treasure_hunt[description]' => 'Nouvelle description',
            'treasure_hunt[createdBy]' => $teamId,
        ]);

        $I->seeResponseCodeIs(200);

        $I->seeCurrentRouteIs('app_treasure_hunt');
        $I->see('Nouveau Titre');
    }
}
