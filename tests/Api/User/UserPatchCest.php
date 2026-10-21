<?php

declare(strict_types=1);

namespace App\Tests\Api\User;

use App\Entity\User;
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

    public function authenticatedUserCanPatchOwnProfile(ApiTester $I): void
    {
        $user = UserFactory::createOne();
        $user = $I->grabEntityFromRepository(User::class, [
            'id' => $user->getId(),
        ]);
        $I->amLoggedInAs($user);

        $data = ['firstname' => 'Nouveau prénom'];

        $I->sendPatch('/api/users/'.$user->getId(), $data);
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(User::class, '/api/users/'.$user->getId());
        $I->seeResponseContainsJson(['firstname' => 'Nouveau prénom']);
    }
}
