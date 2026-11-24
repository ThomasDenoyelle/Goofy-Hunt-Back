<?php

namespace App\Factory;

/**
 * Hands out sequential numbers for generated riddle questions, one sequence per riddle type.
 * Kept outside the factories because Foundry factories are immutable.
 */
final class RiddleQuestionCounter
{
    /**
     * @var array<string, int>
     */
    private static array $counters = [];

    public static function next(string $type): int
    {
        self::$counters[$type] = (self::$counters[$type] ?? 0) + 1;

        return self::$counters[$type];
    }
}
