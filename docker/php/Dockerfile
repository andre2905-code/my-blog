FROM php:8.3-fpm

ARG COMPOSER_NO_DEV=1

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN if [ "$COMPOSER_NO_DEV" = "1" ]; then \
        composer install --no-dev --no-interaction --prefer-dist --no-progress --no-scripts; \
    else \
        composer install --no-interaction --prefer-dist --no-progress --no-scripts; \
    fi

COPY . .

COPY docker/php/php.ini /usr/local/etc/php/conf.d/custom.ini
RUN if [ "$COMPOSER_NO_DEV" = "1" ]; then \
        composer dump-autoload --no-dev --optimize --no-scripts; \
    else \
        composer dump-autoload --optimize --no-scripts; \
    fi \
    && mkdir -p public/images storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan package:discover --ansi \
    && sed -i -e '/^user = /d' -e '/^group = /d' /usr/local/etc/php-fpm.d/www.conf \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chown -R www-data:www-data public/images \
    && chmod -R ug+rwX storage bootstrap/cache

EXPOSE 9000

USER www-data

CMD ["php-fpm"]
