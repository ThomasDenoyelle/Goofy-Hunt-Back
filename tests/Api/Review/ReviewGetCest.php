<?php

declare(strict_types=1);

namespace App\Tests\Api\Review;

use App\Entity\Review;
use App\Factory\ReviewFactory;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class ReviewGetCest
{
    public function getReviewDetail(ApiTester $I): void
    {
        $owner = UserFactory::createOne();
        $team = TeamFactory::createOne([
            'owner' => $owner,
        ]);
        $treasureHunt = TreasureHuntFactory::createOne([
            'createdBy' => $team,
        ]);

        $review = ReviewFactory::createOne([
            'reviewer' => UserFactory::createOne(),
            'treasureHunts' => $treasureHunt,
        ]);

        $I->sendGet('/api/reviews/'.$review->getId());
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(Review::class, '/api/reviews/'.$review->getId());
    }
}
