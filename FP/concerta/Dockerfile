FROM php:8.4-cli-alpine

RUN apk add --no-cache git unzip sqlite sqlite-dev postgresql-dev libzip-dev oniguruma-dev \
    && docker-php-ext-install pdo pdo_pgsql pdo_mysql pdo_sqlite mbstring zip

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chmod +x /app/scripts/railway-start.sh

EXPOSE 8080
CMD ["sh", "/app/scripts/railway-start.sh"]
