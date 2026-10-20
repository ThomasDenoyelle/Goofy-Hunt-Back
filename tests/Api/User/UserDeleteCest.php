<?php

declare(strict_types=1);

namespace App\Tests\Api\User;

use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class UserDeleteCest
{
    public function anonymousUserCannotDeleteUser(ApiTester $I): void
    {
        $user = UserFactory::createOne();

        $I->sendDelete('/api/users/'.$user->getId());

        $I->seeResponseCodeIs(401);
    }
}
