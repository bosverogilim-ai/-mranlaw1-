FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git unzip libzip-dev libpng-dev libonig-dev libxml2-dev libicu-dev sqlite3 libsqlite3-dev \
    && docker-php-ext-install pdo pdo_sqlite zip mbstring exif pcntl bcmath gd intl

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader \
    && npm install \
    && npm run build

RUN cp .env.example .env \
    && sed -i 's/DB_CONNECTION=mysql/DB_CONNECTION=sqlite/' .env \
    && sed -i 's/APP_URL=.*/APP_URL=/' .env \
    && touch database/database.sqlite \
    && php artisan key:generate \
    && php artisan migrate --seed --force \
    && php artisan storage:link

EXPOSE 10000

CMD php artisan serve --host=0.0.0.0 --port=${PORT:-10000}
