#!/bin/sh
set -e
cd /var/www/html
mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache || true
php artisan package:discover --ansi || true
if [ "$APP_ENV" = "production" ]; then
  php artisan config:cache && php artisan route:cache && php artisan view:cache
fi
exec "$@"
