#!/bin/sh
set -e

# Render tells the container which port to use through $PORT
PORT="${PORT:-10000}"
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

cd /var/www/html

# Clear leftovers, then cache config/routes/views for speed
php artisan config:clear || true
php artisan config:cache
php artisan route:cache || true
php artisan view:cache || true

exec apache2-foreground