<?php

declare(strict_types=1);

namespace App\Tests\Api\Review;

use App\Factory\ReviewFactory;
use App\Tests\Support\ApiTester;

final class ReviewPatchCest
{
    public function anonymousUserCannotPatchReview(ApiTester $I): void
    {
        $review = ReviewFactory::createOne();

        $data = [
            'rating' => 0,
            'comment' => 'Pas fou fou',
        ];

        $I->sendPatch('/api/reviews/'.$review->getId(), $data);
        $I->seeResponseCodeIs(401);
    }
}
