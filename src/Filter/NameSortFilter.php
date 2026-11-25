<?php

namespace App\Filter;

use ApiPlatform\Doctrine\Orm\Filter\FilterInterface;
use ApiPlatform\Doctrine\Orm\Util\QueryNameGeneratorInterface;
use ApiPlatform\Metadata\Operation;
use Doctrine\ORM\QueryBuilder;

/**
 * Case-insensitive alphabetical sort on one or more properties.
 * Usage: /users?order=asc or /player_groups?order=desc.
 */
final class NameSortFilter implements FilterInterface
{
    public const VALUES = ['asc', 'desc'];

    /**
     * @param string[] $properties properties to sort by, in the given order
     */
    public function __construct(private readonly array $properties = [])
    {
    }

    public function apply(
        QueryBuilder $queryBuilder,
        QueryNameGeneratorInterface $queryNameGenerator,
        string $resourceClass,
        ?Operation $operation = null,
        array $context = [],
    ): void {
        $value = $context['parameter']?->getValue();

        if (!is_string($value) || !in_array(strtolower($value), self::VALUES, true)) {
            return;
        }

        $direction = strtoupper($value);
        $rootAlias = $queryBuilder->getRootAliases()[0];

        foreach ($this->properties as $index => $property) {
            $hidden = sprintf('nameSortValue%d', $index);
            $queryBuilder
                ->addSelect(sprintf('LOWER(%s.%s) AS HIDDEN %s', $rootAlias, $property, $hidden))
                ->addOrderBy($hidden, $direction);
        }

        $queryBuilder->addOrderBy(sprintf('%s.id', $rootAlias), 'ASC');
    }

    public function getDescription(string $resourceClass): array
    {
        return [];
    }
}
