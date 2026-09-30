FROM node:20-bullseye AS frontend

WORKDIR /app

COPY package*.json ./
RUN npm ci

COPY . .
RUN npm run build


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
    libsqlite3-dev \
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