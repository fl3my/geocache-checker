FROM node:20-alpine AS assets
WORKDIR /app
COPY package*.json ./
RUN npm install
COPY tailwind.config.js postcss.config.js vite.config.js ./
COPY resources/ resources/
COPY app/ app/
RUN npm run build

FROM php:8.5-fpm

# System deps
RUN apt-get update && apt-get install -y \
    git curl unzip libsqlite3-dev libzip-dev \
    libmagickwand-dev libonig-dev libcurl4-openssl-dev \
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    && docker-php-ext-install pdo pdo_sqlite zip mbstring bcmath curl fileinfo \
    && rm -rf /var/lib/apt/lists/*


# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

RUN composer install --optimize-autoloader --no-dev --no-interaction

COPY --from=assets /app/public/build ./public/build

RUN mkdir -p database && touch database/database.sqlite \
    && chown -R www-data:www-data /var/www \
    && chmod -R 775 storage bootstrap/cache database

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]
