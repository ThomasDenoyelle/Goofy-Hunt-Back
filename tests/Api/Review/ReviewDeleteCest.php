<?php

declare(strict_types=1);

namespace App\Tests\Api\Review;

use App\Factory\ReviewFactory;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class ReviewDeleteCest
{
    public function anonymousUserCannotDeleteReview(ApiTester $I): void
    {
        $review = ReviewFactory::createOne([
            'reviewer' => UserFactory::createOne(),
            'treasureHunts' => TreasureHuntFactory::createOne(),
        ]);

        $I->sendDelete('/api/reviews/'.$review->getId());

        $I->seeResponseCodeIs(401);
    }

    /**
     * public function authenticatedUserCanDeleteOwnReview(ApiTester $I): void
     * {
     * $user = UserFactory::createOne();
     * $user = $I->grabEntityFromRepository(\App\Entity\User::class, [
     * 'id' => $user->getId(),
     * ]);
     * $I->amLoggedInAs($user);.
     *
     * $team = TeamFactory::createOne([
     * 'owner' => $user,
     * ]);
     * $treasureHunt = TreasureHuntFactory::createOne([
     * 'createdBy' => $team,
     * ]);
     *
     * $review = ReviewFactory::createOne([
     * 'rating' => 4,
     * 'reviewer' => $user,
     * 'treasureHunts' => $treasureHunt,
     * ]);
     *
     * $I->sendDelete('/api/reviews/'.$review->getId());
     * $I->seeResponseCodeIsSuccessful();
     * }
     */
    public function authenticatedUserCannotDeleteOtherReview(ApiTester $I): void
    {
        $user = UserFactory::createOne();
        $user2 = UserFactory::createOne();

        $team = TeamFactory::createOne([
            'owner' => $user2,
            'teamates' => [$user2],
        ]);

        $treasureHunt = TreasureHuntFactory::createOne([
            'createdBy' => $team,
        ]);

        $user = $I->grabEntityFromRepository(
            \App\Entity\User::class,
            ['id' => $user->getId()]
        );

        $I->amLoggedInAs($user);

        $review = ReviewFactory::createOne([
            'reviewer' => $user2,
            'treasureHunts' => $treasureHunt,
        ]);

        $I->sendDelete('/api/reviews/'.$review->getId());

        $I->seeResponseCodeIs(403);
    }
}
