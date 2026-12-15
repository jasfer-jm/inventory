#!/usr/bin/env bash
echo Running composer...`ncomposer install --no-dev --working-dir=/var/www/html

echo Caching config and routes...`nphp artisan config:cache
php artisan route:cache
php artisan view:cache

echo Running migrations...`nphp artisan migrate --force
