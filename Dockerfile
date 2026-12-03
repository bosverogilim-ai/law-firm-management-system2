FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libsqlite3-dev nodejs npm \
    && docker-php-ext-install pdo_sqlite pdo_mysql zip gd

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader \
    && npm install && npm run build \
    && cp .env.example .env \
    && sed -i 's|APP_URL=http://localhost|APP_URL=https://atmchukuk.onrender.com|g' .env \
    && php artisan key:generate \
    && touch database/database.sqlite \
    && php artisan migrate:fresh --seed --force \
    && php artisan storage:link

CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8000}
