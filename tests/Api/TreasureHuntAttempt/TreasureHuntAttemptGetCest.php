<?php

declare(strict_types=1);

namespace App\Tests\Api\TreasureHuntAttempt;

use App\Entity\TreasureHuntAttempt;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntAttemptFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class TreasureHuntAttemptGetCest
{
    public function getTreasureHuntDetail(ApiTester $I): void
    {
        $owner = UserFactory::createOne();
        $team = TeamFactory::createOne([
            'owner' => $owner,
        ]);
        $treasureHunt = TreasureHuntFactory::createOne([
            'createdBy' => $team,
        ]);

        $treasureHuntAttempt = TreasureHuntAttemptFactory::createOne([
            'treasureHunt' => $treasureHunt,
        ]);

        $I->sendGet('api/treasure_hunt_attempts/'.$treasureHuntAttempt->getId());
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(TreasureHuntAttempt::class, '/api/treasure_hunt_attempts/'.$treasureHuntAttempt->getId());
    }
}
