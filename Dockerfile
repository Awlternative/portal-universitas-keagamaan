# Stage 1: Build aset Vite (CSS/JS)
FROM node:22-alpine AS assets
WORKDIR /app
COPY package*.json .npmrc* ./
RUN npm install --legacy-peer-deps
COPY vite.config.* ./
COPY resources ./resources
COPY public ./public
RUN npm run build

# Stage 2: Runtime PHP 8.4 + FrankenPHP (kompatibel Laravel 13)
FROM dunglas/frankenphp:1-php8.4-bookworm
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && install-php-extensions pdo_pgsql pgsql intl zip gd opcache

WORKDIR /app

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copy dependency list dulu biar layer caching jalan
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-scripts --prefer-dist

# Copy seluruh source code & hasil build Vite
COPY . .
COPY --from=assets /app/public/build ./public/build

# Autoload & folder writable Laravel
RUN composer dump-autoload --optimize --no-dev \
    && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache


COPY Caddyfile /etc/caddy/Caddyfile
ENV PORT=80
ENV SERVER_NAME=:80
USER www-data

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]

