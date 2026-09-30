FROM node:20-bullseye AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build

FROM php:8.4-fpm

FROM php:8.4-fpm

RUN apt-get update && apt-get install -y --no-install-recommends \
    build-essential \
    git \
    unzip \
    zip \
    libzip-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype-dev \
    libwebp-dev \
    zlib1g-dev \
    libonig-dev \
    curl \
    nginx \
    gettext-base \
    pkg-config \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-configure gd \
    --with-freetype \
    --with-jpeg \
    --with-webp

RUN docker-php-ext-install -j"$(nproc)" \
    gd \
    pdo_mysql \
    pdo_sqlite \
    zip

RUN groupadd --system --gid 10001 app \
    && useradd --system --uid 10001 --gid app \
       --home-dir /var/www \
       --shell /usr/sbin/nologin app \
    && sed -ri 's/^user = .*/user = app/; s/^group = .*/group = app/' \
       /usr/local/etc/php-fpm.d/www.conf \
    && printf '%s\n' 'clear_env = no' \
       > /usr/local/etc/php-fpm.d/zz-environment.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .
COPY --from=frontend /app/public/build ./public/build
COPY docker/nginx.conf.template /etc/nginx/templates/app.conf.template
COPY docker/start-container.sh /usr/local/bin/start-container

RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction \
    && php artisan package:discover --ansi \
    && php artisan statamic:install --ansi --no-interaction \
    && php artisan optimize:clear \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R app:app storage bootstrap/cache \
    && chmod -R u=rwX,g=rwX,o= storage bootstrap/cache \
    && chmod 755 /usr/local/bin/start-container

ENV COMPOSER_ALLOW_SUPERUSER=1
ENV PORT=10000

EXPOSE 10000

USER app

CMD ["/usr/local/bin/start-container"]
