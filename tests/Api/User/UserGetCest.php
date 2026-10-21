<?php

declare(strict_types=1);

namespace App\Tests\Api\User;

use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class UserGetCest
{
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
