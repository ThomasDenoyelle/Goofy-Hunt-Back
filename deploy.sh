#!/bin/sh
set -e
cd "$(dirname "$0")"

if [ ! -f .env.prod.local ]; then
    echo "Fichier .env.prod.local manquant : cp .env.prod.example .env.prod.local puis remplissez-le." >&2
    exit 1
fi

COMPOSE="docker compose --env-file .env.prod.local -f compose.yaml -f compose.prod.yaml"

case "${1:-up}" in
    up)
        $COMPOSE up -d --build --remove-orphans
        $COMPOSE ps
        ;;
    logs)
        $COMPOSE logs -f --tail=100
        ;;
    *)
        $COMPOSE "$@"
        ;;
esac
