#!/bin/sh
set -e

if [ "$1" = "php-fpm" ]; then
    php bin/console lexik:jwt:generate-keypair --skip-if-exists

    echo "Attente de la base de données..."
    until php bin/console dbal:run-sql -q "SELECT 1" > /dev/null 2>&1; do
        sleep 2
    done

    php bin/console doctrine:migrations:migrate --no-interaction --allow-no-migration
fi

exec docker-php-entrypoint "$@"
