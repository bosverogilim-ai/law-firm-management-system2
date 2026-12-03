FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite pdo_mysql zip gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader \
    && cp .env.example .env \
    && php artisan key:generate \
    && touch database/database.sqlite \
    && php artisan migrate:fresh --seed --force \
    && php artisan storage:link

CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
