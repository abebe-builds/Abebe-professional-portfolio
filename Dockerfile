# ============================================================
# Stage 1 — PHP dependency installer
# ============================================================
FROM composer:2 AS composer-build

WORKDIR /app

# Copy only what Composer needs first (better layer caching)
COPY composer.json composer.lock ./

# Install PHP deps — no scripts, no dev packages, no autoloader yet
RUN COMPOSER_MEMORY_LIMIT=-1 composer install \
    --no-dev \
    --no-scripts \
    --no-autoloader \
    --no-interaction \
    --prefer-dist

# Copy the rest of the app
COPY . .

# Create required directories then generate optimised autoloader
# COMPOSER_NO_INTERACTION disables scripts that need a running Laravel app
RUN mkdir -p bootstrap/cache storage/framework/views storage/framework/cache storage/framework/sessions \
    && COMPOSER_MEMORY_LIMIT=-1 composer dump-autoload --optimize --no-dev --no-interaction --no-scripts

# ============================================================
# Stage 2 — Node / Vite asset builder
# ============================================================
FROM node:20-alpine AS node-build

WORKDIR /app

# Copy only package files first (better layer caching)
COPY package.json package-lock.json ./

RUN npm ci

# Copy source needed for the build
COPY resources ./resources
COPY public ./public
COPY vite.config.js tsconfig.json ./

RUN npm run build

# ============================================================
# Stage 3 — Production runtime
# ============================================================
FROM php:8.3-fpm-alpine

# Runtime system packages and PHP extensions
RUN apk add --no-cache bash nginx supervisor libpq libzip icu-libs \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS postgresql-dev libzip-dev icu-dev \
    && docker-php-ext-install pdo_pgsql pdo_mysql intl zip opcache \
    && apk del .build-deps

# PHP production settings
RUN cp /usr/local/etc/php/php.ini-production /usr/local/etc/php/php.ini
COPY conf/php/docker-vars.ini /usr/local/etc/php/conf.d/docker-vars.ini
COPY conf/php/www-overrides.conf /usr/local/etc/php-fpm.d/zz-overrides.conf

# Nginx and supervisor config
COPY conf/nginx/nginx-site.conf /etc/nginx/http.d/default.conf
COPY conf/supervisor/supervisord.conf /etc/supervisord.conf

# Start script
COPY conf/start.sh /start.sh
RUN chmod +x /start.sh

WORKDIR /var/www/html

# Copy application source
COPY . .

# Copy vendor from composer stage (no need to install again)
COPY --from=composer-build /app/vendor ./vendor

# Copy compiled Vite assets from node stage
COPY --from=node-build /app/public/build ./public/build

# Ensure all Laravel writable directories exist and fix permissions
RUN mkdir -p bootstrap/cache storage/framework/views storage/framework/cache storage/framework/sessions storage/logs \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Laravel production defaults
ENV APP_ENV=production
ENV APP_DEBUG=false
ENV LOG_CHANNEL=stderr
ENV COMPOSER_ALLOW_SUPERUSER=1

EXPOSE 80

CMD ["/start.sh"]
