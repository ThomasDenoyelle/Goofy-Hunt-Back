<?php

declare(strict_types=1);

namespace App\Tests\Api\TreasureHuntAttempt;

use App\Entity\TreasureHuntAttempt;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntAttemptFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class TreasureHuntAttemptGetCollectionCest
{
    public function _before(ApiTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.TreasureHuntAttempt::class)->execute();

        $em->clear();
    }

    public function showMembersTeam(ApiTester $I): void
    {
        $owner = UserFactory::createOne();
        $team = TeamFactory::createOne([
            'owner' => $owner,
        ]);
        $treasureHunt = TreasureHuntFactory::createOne([
            'createdBy' => $team,
        ]);

        $treasureHuntAttempt = TreasureHuntAttemptFactory::createMany(4, [
            'treasureHunt' => $treasureHunt,
        ]);

        $I->sendGet('/api/treasure_hunt_attempts');

        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();

        $I->seeResponseIsACollection(TreasureHuntAttempt::class, '/api/treasure_hunt_attempts', [
            'member' => 'array',
            'totalItems' => 'integer',
        ]);

        $I->seeResponseContainsJson([
            'totalItems' => 4,
        ]);
    }
}
