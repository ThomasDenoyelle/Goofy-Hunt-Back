<?php

declare(strict_types=1);

namespace App\Tests\Api\User;

use App\Entity\User;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class UserGetCollectionCest
{
    public function _before(ApiTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        // Supprime les données pour isoler chaque test
        $em->createQuery('DELETE FROM '.User::class)->execute();

        $em->clear();
    }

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
