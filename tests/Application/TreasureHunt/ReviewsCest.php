<?php

declare(strict_types=1);

namespace App\Tests\Application\TreasureHunt;

use App\Entity\Review;
use App\Entity\Team;
use App\Entity\TreasureHunt;
use App\Entity\User;
use App\Factory\ReviewFactory;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApplicationTester;

final class ReviewsCest
{
    public function _before(ApplicationTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.User::class)->execute();
        $em->createQuery('DELETE FROM '.TreasureHunt::class)->execute();
        $em->createQuery('DELETE FROM '.Team::class)->execute();
        $em->createQuery('DELETE FROM '.Review::class)->execute();

        $em->clear();
    }

    public function showTreasureHuntWithNoReview(ApplicationTester $I): void
    {
        $plainPassword = 'test';

        $user = UserFactory::createOne([
            'email' => 'user@user.com',
            'password' => $plainPassword,
        ]);

        $team = TeamFactory::createOne([
            'name' => 'Team Test',
            'owner' => $user,
            'teamates' => [$user],
        ]);

        $treasureHunt = TreasureHuntFactory::createOne([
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

        $I->see('Treasure Hunt');
        $I->click('button:has(.fa-comment)');
        $I->see('Avis pour « '.$treasureHunt->getTitle().' »');
        $I->see('Aucun avis déposé pour le moment.');
    }

    public function showTreasureHuntWithTwoReviews(ApplicationTester $I): void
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
            'title' => 'Treasure Hunt',
            'createdBy' => $team,
        ]);

        ReviewFactory::createMany(2, static fn (int $i) => [
            'reviewer' => UserFactory::createOne([
                'email' => "reviewer{$i}@user.com",
            ]),
            'treasureHunts' => $treasureHunt,
        ]);

        $I->amOnRoute('app_login');
        $I->seeResponseCodeIs(200);
        $I->submitForm('form[method="post"]', [
            '_username' => $user->getEmail(),
            '_password' => $plainPassword,
        ]);

        $I->amOnRoute('app_treasure_hunt');
        $I->seeResponseCodeIs(200);

        $I->see('Treasure Hunt');
        $I->click('button:has(.fa-comment)');
        $I->see('Avis pour « '.$treasureHunt->getTitle().' »');
        $I->dontSee('Aucun avis déposé pour le moment.');
        $I->seeNumberOfElements('div.card', 2);
    }
}
