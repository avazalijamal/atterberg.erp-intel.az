FROM node:22-bookworm-slim AS frontend
WORKDIR /build
COPY package.json package-lock.json ./
RUN npm ci
COPY index.html vite.config.js ./
COPY src ./src
RUN npm run build

FROM php:8.4-cli-bookworm
RUN apt-get update && apt-get install -y --no-install-recommends libicu-dev libonig-dev libzip-dev libpng-dev libxml2-dev unzip \
    && docker-php-ext-install pdo_mysql intl mbstring zip gd dom simplexml xml xmlreader xmlwriter \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
COPY composer.json composer.lock artisan ./
COPY app ./app
COPY bootstrap ./bootstrap
COPY database ./database
COPY public/index.php ./public/index.php
COPY resources ./resources
COPY routes ./routes
COPY tests ./tests
COPY --from=frontend /build/public/app ./public/app
RUN mkdir -p bootstrap/cache storage/framework/views storage/framework/cache storage/framework/sessions storage/logs \
    && composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader \
    && chown -R www-data:www-data bootstrap/cache storage
USER www-data
EXPOSE 8000
CMD ["php","artisan","serve","--host=0.0.0.0","--port=8000"]
