#!/bin/sh
set -eu

IP="${1:?Usage: $0 <IP_VM> [version] [utilisateur_ssh]}"
VERSION="${2:-1.0.0}"
SSH_USER="${3:-root}"
BACK_DIR="$(cd "$(dirname "$0")/.." && pwd)"
FRONT_DIR="$BACK_DIR/../sae5-01-front"
PLATFORM=linux/amd64
SSH_KEY="${SSH_KEY:-$HOME/.ssh/id_rsa_vm_iut}"

echo ">> Image PHP"
docker build --platform "$PLATFORM" -f "$BACK_DIR/docker/php/Dockerfile" \
    --target sae501_back_php_prod -t "goofyhunt/back-php:$VERSION" "$BACK_DIR"

echo ">> Image Nginx du back"
docker build --platform "$PLATFORM" -f "$BACK_DIR/docker/php/Dockerfile" \
    --target sae501_back_nginx_prod -t "goofyhunt/back-web:$VERSION" "$BACK_DIR"

echo ">> Image du front (API : http://$IP:8000)"
docker build --platform "$PLATFORM" --target front_prod \
    --build-arg "VITE_API_URL=http://$IP:8000" -t "goofyhunt/front:$VERSION" "$FRONT_DIR"

echo ">> Envoi des images sur $SSH_USER@$IP"
docker save "goofyhunt/back-php:$VERSION" "goofyhunt/back-web:$VERSION" "goofyhunt/front:$VERSION" \
    | gzip | ssh -i "$SSH_KEY" "$SSH_USER@$IP" 'gunzip | docker load'

echo ">> Terminé. Sur la VM : mettre APP_VERSION=$VERSION dans .env puis 'docker compose up -d'"
