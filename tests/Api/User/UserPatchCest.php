<?php

declare(strict_types=1);

namespace App\Tests\Api\User;

use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class UserPatchCest
{
    public function anonymousUserCannotPatchProfile(ApiTester $I): void
    {
        $user = UserFactory::createOne();

        $data = ['firstname' => 'Machin'];

        $I->sendPatch('/api/users/'.$user->getId(), $data);

        $I->seeResponseCodeIs(401);
    }
}
