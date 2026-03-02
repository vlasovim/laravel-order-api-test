# Not for production use

FROM php:8.4-fpm

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    sqlite3

RUN docker-php-ext-install pdo pdo_pgsql
RUN pecl install redis && docker-php-ext-enable redis

COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

RUN cp .env.example .env
RUN composer install --no-interaction

CMD php artisan key:generate \
 && php artisan migrate:fresh --seed --force \
 && php artisan test --stop-on-failure \
 && (while true; do php artisan queue:work --tries=3 --timeout=90; sleep 1; done &) \
 && php artisan serve --host=0.0.0.0 --port=8000
