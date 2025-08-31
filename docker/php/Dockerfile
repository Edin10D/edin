FROM php:8.3-fpm-alpine

# Paquets système
RUN apk add --no-cache bash git icu-dev oniguruma-dev libzip-dev libpng-dev \
    freetype-dev libjpeg-turbo-dev libxml2-dev $PHPIZE_DEPS

# Extensions PHP (Laravel + Filament + Dompdf)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j$(nproc) pdo_mysql intl zip gd mbstring dom bcmath pcntl

# Opcache
RUN docker-php-ext-install opcache

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
