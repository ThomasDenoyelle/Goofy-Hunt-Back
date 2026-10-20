<?php

declare(strict_types=1);

namespace App\Tests\Api\Team;

use App\Entity\Team;
use App\Factory\TeamFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class TeamGetCest
{
    public function _before(ApiTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.Team::class)->execute();
        $em->clear();
    }

    public function getTeamDetail(ApiTester $I): void
    {
        $user = UserFactory::createOne();

        $data = [
            'name' => 'Goofy team',
            'owner' => $user,
            'teamates' => [$user],
            'treasureHunts' => [],
        ];

        $team = TeamFactory::createOne($data);

        $I->sendGet('/api/teams/'.$team->getId());

        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();

        $I->seeResponseMatchesJsonType([
            'id' => 'integer',
            'name' => 'string',
            'owner' => [
                '@id' => 'string',
                '@type' => 'string',
                'id' => 'integer',
                'email' => 'string',
                'firstname' => 'string',
                'lastname' => 'string',
            ],
            'teamates' => 'array',
            'treasureHunts' => 'array',
        ]);
    }
}
