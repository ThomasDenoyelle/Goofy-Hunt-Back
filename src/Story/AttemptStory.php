<?php

namespace App\Story;

use App\Factory\RiddleAttemptFactory;
use App\Factory\TreasureHuntAttemptFactory;
use App\Factory\TreasureHuntFactory;
use App\Repository\RiddleRepository;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

final class AttemptStory extends Story
{
    public function __construct(private readonly RiddleRepository $riddleRepository)
    {
    }

    public function build(): void
    {
        foreach (TreasureHuntFactory::all() as $treasureHunt) {
            $trAttempts = TreasureHuntAttemptFactory::createMany(faker()->numberBetween(0, 5), [
                'treasureHunt' => $treasureHunt,
                'status' => 'IN_PROGRESS',
            ]);
            foreach ($trAttempts as $trAttempt) {
                // Group related to attempt
                if (faker()->boolean(50)) {
                    $playerGroups = $trAttempt->getPlayer()->getPlayerGroups();
                    $trAttempt->setPlayerGroup($playerGroups[array_rand((array) $playerGroups)]);
                }
                // Riddle solves
                // 75% chance to have all riddles solved for this attempt
                if (faker()->boolean(75)) {
                    $riddles = $this->riddleRepository->findInOrderForOneHunt($treasureHunt->getId());
                    foreach ($riddles as $riddle) {
                        // 80% chance to have a valid attempt for this riddle
                        $isValid = faker()->boolean(80);
                        $totalTime = 0;
                        while (!$isValid) {
                            $riddleAttempt = RiddleAttemptFactory::createOne([
                                'riddle' => $riddle,
                                'treasureHuntAttempt' => $trAttempt,
                                'isValid' => $isValid,
                                'finishedAt' => new \DateTimeImmutable(),
                            ]);
                            $totalTime += $riddleAttempt->getSolvingTime();
                            $totalTime += $riddle->getPenalityValue();
                            $isValid = faker()->boolean(80);
                        }
                        $riddleAttempt = RiddleAttemptFactory::createOne([
                            'riddle' => $riddle,
                            'treasureHuntAttempt' => $trAttempt,
                            'isValid' => $isValid,
                            'finishedAt' => new \DateTimeImmutable(),
                        ]);
                        $totalTime += $riddleAttempt->getSolvingTime();
                    }
                    $trAttempt->setStatus('COMPLETED')
                            ->setTotalTime($totalTime ?? null)
                            ->setCompletedAt(new \DateTimeImmutable());
                } elseif (faker()->boolean(50)) {
                    // 50% chance to have some riddles solved for this attempt
                    $riddles = $this->riddleRepository->findInOrderForOneHunt($treasureHunt->getId());
                    $numRiddlesToSolve = faker()->numberBetween(1, count($riddles) - 1);
                    $riddlesToSolve = array_slice($riddles, 0, $numRiddlesToSolve);
                    foreach ($riddlesToSolve as $riddle) {
                        // 80% chance to have a valid attempt for this riddle
                        $isValid = faker()->boolean(80);
                        $totalTime = 0;
                        while (!$isValid) {
                            $riddleAttempt = RiddleAttemptFactory::createOne([
                                'riddle' => $riddle,
                                'treasureHuntAttempt' => $trAttempt,
                                'isValid' => $isValid,
                            ]);
                            $totalTime += $riddleAttempt->getSolvingTime();
                            $totalTime += $riddle->getPenalityValue();
                            $isValid = faker()->boolean(80);
                        }
                        $trAttempt->setTotalTime($totalTime);
                    }
                }
            }
        }
    }
}
