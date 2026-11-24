<?php

namespace App\Filter;

use ApiPlatform\Doctrine\Orm\Filter\FilterInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use App\Entity\Review;
use App\Entity\TreasureHuntAttempt;
use Doctrine\ORM\QueryBuilder;

final class HuntSortFilter implements FilterInterface
{
    public const VALUES = ['createdAt', '-createdAt', 'rating', '-rating', 'attempts', '-attempts'];

    public function apply(
        QueryBuilder $queryBuilder,
        QueryNameGeneratorInterface $queryNameGenerator,
        string $resourceClass,
        ?Operation $operation = null,
        array $context = [],
    ): void {
        $value = $context['parameter']?->getValue();

        if (!is_string($value) || !in_array($value, self::VALUES, true)) {
            return;
        }

        $direction = str_starts_with($value, '-') ? 'DESC' : 'ASC';
        $field = ltrim($value, '-');

        $rootAlias = $queryBuilder->getRootAliases()[0];
        $huntAlias = $rootAlias;

        if (TreasureHuntAttempt::class === $resourceClass) {
            $huntAlias = $queryNameGenerator->generateJoinAlias('sortHunt');
            $queryBuilder->join(sprintf('%s.treasureHunt', $rootAlias), $huntAlias);
        }

        $sortExpression = match ($field) {
            'createdAt' => sprintf('%s.createdAt', $huntAlias),
            'rating' => $this->addHiddenSelect(
                $queryBuilder,
                sprintf(
                    '(SELECT COALESCE(AVG(sortReview.rating), 0) FROM %s sortReview WHERE sortReview.treasureHunts = %s)',
                    Review::class,
                    $huntAlias
                )
            ),
            'attempts' => $this->addHiddenSelect(
                $queryBuilder,
                sprintf(
                    '(SELECT COUNT(sortAttempt.id) FROM %s sortAttempt WHERE sortAttempt.treasureHunt = %s)',
                    TreasureHuntAttempt::class,
                    $huntAlias
                )
            ),
        };

        $queryBuilder
            ->orderBy($sortExpression, $direction)
            ->addOrderBy(sprintf('%s.id', $rootAlias), 'ASC');
    }

    public function getDescription(string $resourceClass): array
    {
        return [];
    }

    private function addHiddenSelect(QueryBuilder $queryBuilder, string $expression): string
    {
        $queryBuilder->addSelect(sprintf('%s AS HIDDEN huntSortValue', $expression));

        return 'huntSortValue';
    }
}
