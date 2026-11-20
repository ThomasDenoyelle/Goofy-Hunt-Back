<?php

declare(strict_types=1);

namespace App\Tests\Api\Review;

use App\Entity\Review;
use App\Factory\ReviewFactory;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class ReviewGetCollectionCest
{
    public function _before(ApiTester $I): void
    {
        $em = $I->grabService('doctrine.orm.entity_manager');

        $em->createQuery('DELETE FROM '.Review::class)->execute();

        $em->clear();
    }

    public function getReviewCollection(ApiTester $I): void
    {
        $owner = UserFactory::createOne();
        $team = TeamFactory::createOne([
            'owner' => $owner,
        ]);
        $treasureHunt = TreasureHuntFactory::createOne([
            'createdBy' => $team,
        ]);

        ReviewFactory::createMany(4, static fn () => [
            'reviewer' => UserFactory::createOne(),
            'treasureHunts' => $treasureHunt,
        ]);

        $I->sendGet('/api/reviews');

        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();

        $I->seeResponseIsACollection(Review::class, '/api/reviews', [
            'member' => 'array',
            'totalItems' => 'integer',
        ]);

        $I->seeResponseContainsJson([
            'totalItems' => 4,
        ]);
    }
}
