FROM php:8.3-fpm-alpine

WORKDIR /var/www/testtask

RUN apk add --no-cache \
        bash \
        composer \
        curl \
        git \
        icu-dev \
        libxml2-dev \
        libzip-dev \
        mysql-client \
        oniguruma-dev \
        sqlite-dev \
        unzip \
    && docker-php-ext-install -j"$(nproc)" \
        bcmath \
        exif \
        intl \
        mbstring \
        opcache \
        pcntl \
        pdo_mysql \
        pdo_sqlite \
        xml \
        zip \
    && printf '%s\n' '#!/bin/sh' 'exec /usr/local/bin/php /usr/bin/composer.phar "$@"' > /usr/local/bin/composer \
    && chmod +x /usr/local/bin/composer

CMD ["php-fpm", "-F"]
