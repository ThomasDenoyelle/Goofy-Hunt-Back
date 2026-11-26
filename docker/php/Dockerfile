ARG PHP_VERSION=8.4
ARG NGINX_VERSION=stable

FROM php:${PHP_VERSION}-fpm-alpine AS sae501_back_php

RUN apk add --no-cache \
        git \
        curl \
        bash \
        postgresql-libs \
        icu-libs \
        libzip \
    && apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        libpq-dev \
        icu-dev \
        libzip-dev \
    && docker-php-ext-install -j$(nproc) \
        pdo_pgsql \
        intl \
        zip \
        opcache \
    && apk del .build-deps

RUN printf "upload_max_filesize=10M\npost_max_size=12M\n" > "$PHP_INI_DIR/conf.d/uploads.ini"

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

ENV COMPOSER_ALLOW_SUPERUSER=1

WORKDIR /var/www/symfony

FROM nginx:${NGINX_VERSION}-alpine AS sae501_back_nginx

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf

WORKDIR /var/www/symfony/public

FROM sae501_back_php AS sae501_back_php_prod

ARG APP_ENV=prod
ENV APP_ENV=${APP_ENV}

RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"

COPY composer.json composer.lock symfony.lock ./
RUN set -eux; \
    composer install --prefer-dist --no-dev --no-scripts --no-progress; \
    composer clear-cache

COPY .env ./
RUN composer dump-env prod

COPY assets assets/
COPY bin bin/
COPY config config/
COPY migrations migrations/
COPY public public/
COPY src src/
COPY templates templates/
COPY importmap.php ./

RUN apk add --no-cache nodejs npm
COPY package.json package-lock.json ./
RUN npm ci

RUN set -eux; \
    mkdir -p var/cache var/log public/uploads/avatars public/uploads/riddlePhotos; \
    composer dump-autoload --classmap-authoritative --no-dev; \
    composer run-script --no-dev post-install-cmd; \
    chmod +x bin/console; sync; \
    bin/console tailwind:build --minify; \
    bin/console asset-map:compile; \
    bin/console lexik:jwt:generate-keypair --skip-if-exists; \
    chmod -R a+rX .; \
    chown -R www-data:www-data var public/uploads config/jwt

FROM sae501_back_nginx AS sae501_back_nginx_prod

COPY --from=sae501_back_php_prod /var/www/symfony/public/ ./
