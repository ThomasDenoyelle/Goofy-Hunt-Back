<?php

declare(strict_types=1);

namespace App\Tests\Api\Team;

use App\Entity\Team;
use App\Factory\TeamFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class TeamGetCollectionCest
{
    public function _before(ApiTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.Team::class)->execute();

        $em->clear();
    }

    public function getTeamCollection(ApiTester $I): void
    {
        $user = UserFactory::createOne();

        TeamFactory::createMany(4, [
            'owner' => $user,
        ]);

        $I->sendGet('/api/teams');

        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();

        $I->seeResponseIsACollection(Team::class, '/api/teams', [
            'member' => 'array',
            'totalItems' => 'integer',
        ]);

        $I->seeResponseContainsJson([
            'totalItems' => 4,
        ]);
    }
}
