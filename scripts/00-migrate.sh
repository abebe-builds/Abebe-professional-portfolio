#!/usr/bin/env bash
set -e

echo "==> Discovering packages..."
php artisan package:discover --ansi

echo "==> Running database migrations..."
php artisan migrate --force

echo "==> Caching config, routes and views..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Deploy scripts complete."
