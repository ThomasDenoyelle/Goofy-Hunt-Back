<?php

declare(strict_types=1);

namespace App\Tests\Api\User;

use App\Entity\User;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class UserGetCest
{
    public function _before(ApiTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.User::class)->execute();
        $em->clear();
    }

    public function getUserDetail(ApiTester $I): void
    {
        $data = [
            'email' => 'john@doe.com',
            'firstname' => 'John',
            'lastname' => 'Doe',
        ];

        $user = UserFactory::createOne($data);

        $I->sendGet('/api/users/'.$user->getId());

        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();

        $I->seeResponseMatchesJsonType([
            'id' => 'integer',
            'firstname' => 'string',
            'lastname' => 'string',
            'email' => 'string',
        ]);
    }
}
