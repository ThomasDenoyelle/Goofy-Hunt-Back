<?php

declare(strict_types=1);

namespace App\Doctrine;

use Doctrine\Bundle\DoctrineBundle\Attribute\AsMiddleware;
use Doctrine\DBAL\Driver;
use Doctrine\DBAL\Driver\Connection;
use Doctrine\DBAL\Driver\Middleware;
use Doctrine\DBAL\Driver\Middleware\AbstractDriverMiddleware;
use Symfony\Component\DependencyInjection\Attribute\When;

/**
 * Disables SQLite disk syncing in the test environment: the test database is disposable,
 * and skipping the fsync on every write makes the test suite much faster.
 */
#[When(env: 'test')]
#[AsMiddleware]
final class SqliteTestPragmaMiddleware implements Middleware
{
    public function wrap(Driver $driver): Driver
    {
        return new class($driver) extends AbstractDriverMiddleware {
            public function connect(array $params): Connection
            {
                $connection = parent::connect($params);

                if (in_array($params['driver'] ?? null, ['pdo_sqlite', 'sqlite3'], true)) {
                    $connection->exec('PRAGMA synchronous = OFF');
                    $connection->exec('PRAGMA journal_mode = MEMORY');
                }

                return $connection;
            }
        };
    }
}
