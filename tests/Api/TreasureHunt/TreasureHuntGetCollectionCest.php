<?php

declare(strict_types=1);

namespace App\Tests\Api\TreasureHunt;

use App\Entity\TreasureHunt;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class TreasureHuntGetCollectionCest
{
    public function _before(ApiTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.TreasureHunt::class)->execute();

        $em->clear();
    }

    public function getTreasureHuntCollection(ApiTester $I): void
    {
        $owner = UserFactory::createOne();
        $team = TeamFactory::createOne([
            'owner' => $owner,
        ]);

        TreasureHuntFactory::createMany(4, [
            'createdBy' => $team,
        ]);

        $I->sendGet('/api/treasure_hunts');

        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();

        $I->seeResponseIsACollection(TreasureHunt::class, '/api/treasure_hunts', [
            'member' => 'array',
            'totalItems' => 'integer',
        ]);

        $I->seeResponseContainsJson([
            'totalItems' => 4,
        ]);
    }
}
