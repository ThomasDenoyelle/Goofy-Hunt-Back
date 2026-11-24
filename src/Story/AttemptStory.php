<?php

namespace App\Story;

use App\Entity\PlayerGroup;
use App\Entity\Riddle;
use App\Entity\TextFieldRiddle;
use App\Entity\TreasureHunt;
use App\Entity\TreasureHuntAttempt;
use App\Entity\User;
use App\Factory\PlayerGroupFactory;
use App\Factory\RiddleAttemptFactory;
use App\Factory\TreasureHuntAttemptFactory;
use App\Factory\TreasureHuntFactory;
use App\Factory\UserFactory;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;
use function Zenstruck\Foundry\Persistence\flush_after;

final class AttemptStory extends Story
{
    private const MAX_ATTEMPTS_PER_HUNT = 12;

    private const MAIN_PLAYER_EMAIL = 'user@user.com';

    private const MAIN_PLAYER_STATUSES = ['COMPLETED', 'COMPLETED', 'PAUSED', 'IN_PROGRESS'];

    /**
     * @var array<int, list<PlayerGroup>>
     */
    private array $groupsByPlayer = [];

    public function build(): void
    {
        $users = UserFactory::all();
        $hunts = TreasureHuntFactory::all();
        $mainPlayer = UserFactory::repository()->findOneBy(['email' => self::MAIN_PLAYER_EMAIL]);
        $this->groupsByPlayer = $this->groupsByPlayer();

        flush_after(function () use ($users, $hunts, $mainPlayer): void {
            foreach ($hunts as $hunt) {
                $candidates = $this->eligiblePlayers($hunt, $users, $mainPlayer);
                $attemptCount = min(count($candidates), faker()->numberBetween(0, self::MAX_ATTEMPTS_PER_HUNT));

                foreach (faker()->randomElements($candidates, $attemptCount) as $player) {
                    $this->createAttempt($hunt, $player, $this->randomStatus());
                }
            }

            if (null === $mainPlayer) {
                return;
            }

            $mainPlayerHunts = array_values(array_filter(
                $hunts,
                fn (TreasureHunt $hunt) => [] !== $this->eligiblePlayers($hunt, [$mainPlayer])
            ));
            $selectedHunts = faker()->randomElements(
                $mainPlayerHunts,
                min(count($mainPlayerHunts), count(self::MAIN_PLAYER_STATUSES))
            );

            foreach ($selectedHunts as $index => $hunt) {
                $this->createAttempt($hunt, $mainPlayer, self::MAIN_PLAYER_STATUSES[$index]);
            }
        });
    }

    /**
     * @param list<User> $users
     *
     * @return list<User>
     */
    private function eligiblePlayers(TreasureHunt $hunt, array $users, ?User $excluded = null): array
    {
        $team = $hunt->getCreatedBy();
        $designers = [$team?->getOwner(), ...($team?->getTeamates()->toArray() ?? [])];

        return array_values(array_filter(
            $users,
            fn (User $user) => $user !== $excluded && !in_array($user, $designers, true)
        ));
    }

    private function randomStatus(): string
    {
        $roll = faker()->numberBetween(1, 100);

        return match (true) {
            $roll <= 55 => 'COMPLETED',
            $roll <= 80 => 'PAUSED',
            default => 'IN_PROGRESS',
        };
    }

    private function createAttempt(TreasureHunt $hunt, User $player, string $status): void
    {
        $riddles = $hunt->getRiddles()->toArray();
        usort($riddles, fn (Riddle $a, Riddle $b) => $a->getOrderNum() <=> $b->getOrderNum());

        $solvedCount = match (true) {
            'COMPLETED' === $status => count($riddles),
            count($riddles) <= 1 => 0,
            default => faker()->numberBetween(1, count($riddles) - 1),
        };

        $startedAt = \DateTimeImmutable::createFromMutable(faker()->dateTimeBetween(
            $hunt->getCreatedAt()?->format('Y-m-d H:i:s') ?? '-6 months',
            'now'
        ));

        $attempt = TreasureHuntAttemptFactory::createOne([
            'treasureHunt' => $hunt,
            'player' => $player,
            'status' => $status,
            'startedAt' => $startedAt,
            'completedAt' => null,
            'totalTime' => 0.0,
            'playerGroup' => $this->randomGroup($player),
        ]);

        $currentTime = $startedAt;
        $totalTime = 0.0;

        foreach (array_slice($riddles, 0, $solvedCount) as $riddle) {
            $failures = faker()->randomElement([0, 0, 0, 1, 1, 2]);

            for ($i = 0; $i < $failures; ++$i) {
                $totalTime += $this->createRiddleAttempt($attempt, $riddle, false, $currentTime);
                $totalTime += (float) $riddle->getPenalityValue();
            }

            $totalTime += $this->createRiddleAttempt($attempt, $riddle, true, $currentTime);
        }

        $attempt->setTotalTime(round($totalTime, 2));

        if ('COMPLETED' === $status) {
            $attempt->setCompletedAt($currentTime);
        }
    }

    private function createRiddleAttempt(
        TreasureHuntAttempt $attempt,
        Riddle $riddle,
        bool $isValid,
        \DateTimeImmutable &$currentTime,
    ): float {
        $solvingTime = faker()->randomFloat(2, 20, 300);
        $startedAt = $currentTime;
        $currentTime = $currentTime->modify(sprintf('+%d seconds', (int) ceil($solvingTime)));

        RiddleAttemptFactory::createOne([
            'treasureHuntAttempt' => $attempt,
            'riddle' => $riddle,
            'isValid' => $isValid,
            'answer' => $isValid && $riddle instanceof TextFieldRiddle ? $riddle->getAnswer() : faker()->word(),
            'solvingTime' => $solvingTime,
            'startedAt' => $startedAt,
            'finishedAt' => $currentTime,
        ]);

        return $solvingTime;
    }

    private function randomGroup(User $player): ?PlayerGroup
    {
        $groups = $this->groupsByPlayer[$player->getId()] ?? [];

        if ([] === $groups || !faker()->boolean(30)) {
            return null;
        }

        return faker()->randomElement($groups);
    }

    /**
     * @return array<int, list<PlayerGroup>>
     */
    private function groupsByPlayer(): array
    {
        $groupsByPlayer = [];

        foreach (PlayerGroupFactory::all() as $group) {
            foreach ($group->getPlayers() as $player) {
                $groupsByPlayer[$player->getId()][] = $group;
            }
        }

        return $groupsByPlayer;
    }
}
