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

    public function authenticatedUserCanDeleteOwnProfile(ApiTester $I): void
    {
        $user = UserFactory::createOne();

        $user = $I->grabEntityFromRepository(\App\Entity\User::class, [
            'id' => $user->getId(),
        ]);

        $I->amLoggedInAs($user);

        $I->sendDelete('/api/users/'.$user->getId());

        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserCannotDeleteOtherProfile(ApiTester $I): void
    {
        $user = UserFactory::createOne();
        $user2 = UserFactory::createOne();

        $user = $I->grabEntityFromRepository(\App\Entity\User::class, [
            'id' => $user->getId(),
        ]);

        $I->amLoggedInAs($user);

        $I->sendDelete('/api/users/'.$user2->getId());

        $I->seeResponseCodeIs(403);
    }
}
