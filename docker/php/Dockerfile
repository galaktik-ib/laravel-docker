FROM php:8.3-fpm

RUN apt update && apt install -y \
    git unzip curl libzip-dev \
    && docker-php-ext-install pdo pdo_mysql zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY conf.d/*.ini /usr/local/etc/php/conf.d/

WORKDIR /var/www

