#!/usr/bin/env bash
set -e

PORT="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

php artisan package:discover --ansi || true
php artisan config:clear || true
php artisan view:clear || true

exec apache2-foreground
