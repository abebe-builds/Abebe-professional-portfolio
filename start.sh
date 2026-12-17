#!/usr/bin/env bash
set -e

echo "==> Running database migrations..."
php artisan migrate --force

echo "==> Clearing stale caches..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Starting application..."
php artisan serve --host 0.0.0.0 --port "${PORT:-8000}"
