<?php

declare(strict_types=1);

namespace App\Tests\Api\Review;

use App\Entity\Review;
use App\Entity\TreasureHunt;
use App\Entity\User;
use App\Factory\TeamFactory;
use App\Factory\TreasureHuntAttemptFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;

final class ReviewPostCest
{
    public function anonymousUserCannotPostReview(ApiTester $I): void
    {
        TeamFactory::createOne(['owner' => UserFactory::createOne()]);
        $treasureHunt = TreasureHuntFactory::createOne();

        $I->sendPost('/api/reviews', $this->reviewData($treasureHunt));

        $I->seeResponseCodeIs(401);
    }

    public function userCannotReviewHuntWithoutAttempt(ApiTester $I): void
    {
        $user = UserFactory::createOne();
        TeamFactory::createOne(['owner' => $user]);
        $treasureHunt = TreasureHuntFactory::createOne();
        $I->amLoggedInAs($this->grabUser($I, $user));

        $I->sendPost('/api/reviews', $this->reviewData($treasureHunt));

        $I->seeResponseCodeIs(403);
        $I->dontSeeInRepository(Review::class, ['treasureHunts' => $treasureHunt->getId()]);
    }

    public function userCannotReviewUnfinishedHunt(ApiTester $I): void
    {
        $user = UserFactory::createOne();
        TeamFactory::createOne(['owner' => UserFactory::createOne()]);
        $treasureHunt = TreasureHuntFactory::createOne();
        TreasureHuntAttemptFactory::createOne([
            'player' => $user,
            'treasureHunt' => $treasureHunt,
            'status' => 'IN_PROGRESS',
        ]);
        $I->amLoggedInAs($this->grabUser($I, $user));

        $I->sendPost('/api/reviews', $this->reviewData($treasureHunt));

        $I->seeResponseCodeIs(403);
        $I->dontSeeInRepository(Review::class, ['treasureHunts' => $treasureHunt->getId()]);
    }

    public function userCanReviewCompletedHunt(ApiTester $I): void
    {
        $user = UserFactory::createOne();
        TeamFactory::createOne(['owner' => UserFactory::createOne()]);
        $treasureHunt = TreasureHuntFactory::createOne();
        TreasureHuntAttemptFactory::createOne([
            'player' => $user,
            'treasureHunt' => $treasureHunt,
            'status' => 'COMPLETED',
        ]);
        $I->amLoggedInAs($this->grabUser($I, $user));

        $I->sendPost('/api/reviews', $this->reviewData($treasureHunt));

        $I->seeResponseCodeIs(201);
        $I->seeResponseContainsJson(['rating' => 4, 'comment' => 'Super chasse !']);
        $I->seeInRepository(Review::class, [
            'treasureHunts' => $treasureHunt->getId(),
            'reviewer' => $user->getId(),
        ]);
    }

    public function userCanGiveHalfStarRating(ApiTester $I): void
    {
        $treasureHunt = $this->completedHuntFor($I);

        $I->sendPost('/api/reviews', $this->reviewData($treasureHunt, 4.5));

        $I->seeResponseCodeIs(201);
        $I->seeResponseContainsJson(['rating' => 4.5]);
    }

    public function ratingMustBeAMultipleOfHalf(ApiTester $I): void
    {
        $treasureHunt = $this->completedHuntFor($I);

        $I->sendPost('/api/reviews', $this->reviewData($treasureHunt, 4.3));

        $I->seeResponseCodeIs(422);
        $I->dontSeeInRepository(Review::class, ['treasureHunts' => $treasureHunt->getId()]);
    }

    private function completedHuntFor(ApiTester $I): TreasureHunt
    {
        $user = UserFactory::createOne();
        TeamFactory::createOne(['owner' => UserFactory::createOne()]);
        $treasureHunt = TreasureHuntFactory::createOne();
        TreasureHuntAttemptFactory::createOne([
            'player' => $user,
            'treasureHunt' => $treasureHunt,
            'status' => 'COMPLETED',
        ]);
        $I->amLoggedInAs($this->grabUser($I, $user));

        return $treasureHunt;
    }

    /**
     * @return array<string, mixed>
     */
    private function reviewData(TreasureHunt $treasureHunt, float $rating = 4): array
    {
        return [
            'rating' => $rating,
            'comment' => 'Super chasse !',
            'treasureHunts' => '/api/treasure_hunts/'.$treasureHunt->getId(),
        ];
    }

    private function grabUser(ApiTester $I, User $user): User
    {
        return $I->grabEntityFromRepository(User::class, ['id' => $user->getId()]);
    }
}
