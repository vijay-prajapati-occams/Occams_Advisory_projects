# syntax=docker/dockerfile:1
# Travel Agency Website Factory – production image (PHP-FPM). Nginx runs as a separate container.

# ---- 1. Front-end assets ---------------------------------------------------------------------
FROM node:22-alpine AS assets
WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund
COPY vite.config.ts tsconfig.json ./
COPY resources ./resources
# Ziggy's route helper is served by the @routes Blade directive, so no PHP is needed for the build.
RUN npm run build:fast

# ---- 2. PHP dependencies ---------------------------------------------------------------------
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --ignore-platform-reqs
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-scripts

# ---- 3. Runtime ------------------------------------------------------------------------------
FROM php:8.4-fpm-alpine AS app
WORKDIR /var/www/html

RUN apk add --no-cache icu-libs libpq libzip libpng libjpeg-turbo libwebp libavif freetype postgresql16-client \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS icu-dev libpq-dev libzip-dev libpng-dev libjpeg-turbo-dev libwebp-dev libavif-dev freetype-dev linux-headers \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp --with-avif \
    && docker-php-ext-install -j"$(nproc)" pdo_pgsql pgsql gd intl zip bcmath pcntl opcache exif \
    && apk del .build-deps

COPY docker/php/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY --from=vendor /app /var/www/html
COPY --from=assets /app/public/build /var/www/html/public/build

RUN chown -R www-data:www-data storage bootstrap/cache \
    && php artisan storage:link || true

USER www-data
EXPOSE 9000
CMD ["php-fpm"]
