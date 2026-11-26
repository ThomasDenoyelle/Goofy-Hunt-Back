ARG PHP_VERSION=8.4
ARG NGINX_VERSION=1.31.10

# PHP base image
FROM php:${PHP_VERSION}-fpm-alpine AS sae501_back_php

# Install system dependencies and PHP extensions
RUN apk add --no-cache \
        git \
        curl \
        bash \
        postgresql-libs \
        icu-libs \
        libzip \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        postgresql-dev \
        icu-dev \
        libzip-dev \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_pgsql \
        intl \
        zip \
        opcache \
    && apk del .build-deps

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www/symfony


FROM nginx:${NGINX_VERSION} AS sae501_back_nginx

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

WORKDIR /var/www/symfony/public

# PHP production image
FROM sae501_back_php AS sae501_back_php_prod

ARG APP_ENV=prod
ENV APP_ENV=${APP_ENV}

COPY composer.json composer.lock symfony.lock ./

RUN set -eux; \
    composer install --prefer-dist --no-dev --no-scripts --no-progress; \
    composer clear-cache

COPY .env ./
RUN set -eux; \
    composer dump-env prod
COPY assets assets/
COPY bin bin/
COPY config config/
COPY migrations migrations/
COPY public public/
COPY src src/
COPY templates templates/

# Install Node.js dependencies
RUN apk add --no-cache nodejs npm

COPY package.json package-lock.json ./
RUN npm ci

RUN php bin/console tailwind:build --minify

RUN php bin/console importmap:require --path=assets/app.js --entrypoint app

RUN set -eux; \
    mkdir -p var/cache var/log; \
    composer dump-autoload --classmap-authoritative --no-dev; \
    composer run-script --no-dev post-install-cmd; \
    chmod +x bin/console; \
    bin/console asset-map:compile

# Nginx production image
FROM sae501_back_nginx AS sae501_back_nginx_prod

COPY --from=sae501_back_php_prod /var/www/symfony/public/ ./
