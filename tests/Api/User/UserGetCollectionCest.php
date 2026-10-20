<?php

declare(strict_types=1);

namespace App\Tests\Api\User;

use App\Entity\User;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class UserGetCollectionCest
{
    public function getUserCollection(ApiTester $I): void
    {
        UserFactory::createMany(4);

        $I->sendGet('/api/users');

        $I->seeResponseIsACollection(User::class, '/api/users', [
            'member' => 'array',
            'totalItems' => 'integer',
        ]);

        $I->seeResponseContainsJson([
            'totalItems' => 4,
        ]);
    }
}
