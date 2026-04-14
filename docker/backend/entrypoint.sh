#!/bin/bash
set -e

cd /var/www/html

echo "==> Installing Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader

echo "==> Setting up .env..."
if [ ! -f .env ]; then
    cp .env.example .env
fi

echo "==> Generating app key..."
php artisan key:generate --no-interaction --force

echo "==> Running migrations and seeders..."
php artisan migrate --force --seed

echo "==> Clearing caches..."
php artisan config:clear
php artisan route:clear

echo "==> Starting PHP-FPM..."
exec php-fpm
