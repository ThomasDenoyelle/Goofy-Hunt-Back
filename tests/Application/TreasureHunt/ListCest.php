<?php

declare(strict_types=1);

namespace App\Tests\Application\TreasureHunt;

use App\Entity\TreasureHunt;
use App\Entity\User;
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
}
