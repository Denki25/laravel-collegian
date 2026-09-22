FROM node:20-bullseye AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm install

COPY . .
RUN npm run build

FROM php:8.4-cli

RUN apt-get update && apt-get install -y --no-install-recommends \
    build-essential git unzip zip libzip-dev libpng-dev libjpeg62-turbo-dev libfreetype-dev libwebp-dev zlib1g-dev libonig-dev curl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) gd pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .
COPY --from=frontend /app/public/build ./public/build

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database \
    && chmod -R 777 storage bootstrap/cache database \
    && cp .env.example .env || true \
    && touch database/database.sqlite \
    && chmod -R 777 database \
    && composer install --no-dev --optimize-autoloader --no-scripts --no-interaction \
    && (php artisan key:generate --force || true) \
    && (php artisan package:discover --ansi || true) \
    && (php artisan statamic:install --ansi --no-interaction || true) \
    && (php artisan optimize:clear || true)

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV PORT=10000

EXPOSE 10000

CMD sh -c "php artisan migrate --force || true; php artisan serve --host=0.0.0.0 --port=${PORT}"
