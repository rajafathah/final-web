#!/bin/sh

echo "Running production optimizations..."
php artisan config:clear
php artisan route:clear
php artisan view:clear

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "Creating storage link..."
php artisan storage:link --force || true

echo "Running migrations..."
php artisan migrate --force

echo "Starting Web Server..."
php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
