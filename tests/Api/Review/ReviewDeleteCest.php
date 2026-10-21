<?php

declare(strict_types=1);

namespace App\Tests\Api\Review;

use App\Factory\ReviewFactory;
use App\Tests\Support\ApiTester;

final class ReviewDeleteCest
{
    public function anonymousUserCannotDeleteReview(ApiTester $I): void
    {
        $review = ReviewFactory::createOne();

        $I->sendDelete('/api/reviews/'.$review->getId());

        $I->seeResponseCodeIs(401);
    }
}
