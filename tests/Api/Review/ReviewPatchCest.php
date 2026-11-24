<?php

declare(strict_types=1);

namespace App\Tests\Api\Review;

use App\Entity\Review;
use App\Entity\User;
use App\Factory\ReviewFactory;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class ReviewPatchCest
{
    public function anonymousUserCannotPatchReview(ApiTester $I): void
    {
        TeamFactory::createOne();
        $user = UserFactory::createOne();
        $treasureHunt = TreasureHuntFactory::createOne();

        $review = ReviewFactory::createOne([
            'reviewer' => $user,
            'treasureHunts' => $treasureHunt,
        ]);

        $data = [
            'rating' => 0,
            'comment' => 'Pas fou fou',
        ];

        $I->sendPatch('/api/reviews/'.$review->getId(), $data);
        $I->seeResponseCodeIs(401);
    }

    /**
     * public function authenticatedUserCanPatchOwnReview(ApiTester $I): void
     * {
     * $user = UserFactory::createOne();
     * $user = $I->grabEntityFromRepository(User::class, [
     * 'id' => $user->getId(),
     * ]);
     * $I->amLoggedInAs($user);
     * $treasureHunt = TreasureHuntFactory::createOne();.
     *
     * $review = ReviewFactory::createOne([
     * 'rating' => 4,
     * 'reviewer' => $user,
     * 'treasureHunts' => $treasureHunt,
     * ]);
     *
     * $I->assertNotNull($review->getId());
     * $I->assertSame($user->getId(), $review->getReviewer()->getId());
     *
     * $data = [
     * 'rating' => 5,
     * ];
     *
     * $I->sendPatch('/api/reviews/'.$review->getId(), $data);
     *
     * $I->seeResponseCodeIsSuccessful();
     * $I->seeResponseIsJson();
     * $I->seeResponseIsAnEntity(Review::class, '/api/reviews/'.$review->getId());
     * $I->seeResponseContainsJson(['rating' => 5]);
     * }
     */
    public function authenticatedUserCanPatchOtherUserReview(ApiTester $I): void
    {
        $user = UserFactory::createOne();
        $user2 = UserFactory::createOne();
        TeamFactory::createOne();

        $user = $I->grabEntityFromRepository(User::class, [
            'id' => $user->getId(),
        ]);
        $I->amLoggedInAs($user);
        $treasureHunt = TreasureHuntFactory::createOne();

        $review = ReviewFactory::createOne([
            'rating' => 4,
            'reviewer' => $user2,
            'treasureHunts' => $treasureHunt,
        ]);

        $data = [
            'rating' => 5,
        ];

        $I->sendPatch('/api/reviews/'.$review->getId(), $data);

        $I->seeResponseCodeIs(403);
    }
}
