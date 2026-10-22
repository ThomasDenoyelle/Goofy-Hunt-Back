<?php

declare(strict_types=1);

namespace App\Tests\Api\TreasureHunt;

use App\Entity\TreasureHunt;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class TreasureHuntGetCest
{
    public function getTreasureHuntDetail(ApiTester $I): void
    {
        $owner = UserFactory::createOne();
        $team = TeamFactory::createOne([
            'owner' => $owner,
        ]);

        $data = [
            'title' => 'Goofy Hunt',
            'description' => 'Description',
            'createdBy' => $team,
        ];
        $treasureHunt = TreasureHuntFactory::createOne($data);

        $I->sendGet('api/treasure_hunts/'.$treasureHunt->getId());

        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(TreasureHunt::class, '/api/treasure_hunts/'.$treasureHunt->getId());
    }
}
