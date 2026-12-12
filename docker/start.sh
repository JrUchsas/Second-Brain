#!/bin/sh
set -e

PORT_NUM="${PORT:-10000}"

sed -ri -e "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT_NUM}>/" /etc/apache2/sites-available/000-default.conf
sed -ri -e "s/^Listen [0-9]+/Listen ${PORT_NUM}/" /etc/apache2/ports.conf

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
rm -f bootstrap/cache/*.php

php artisan package:discover --ansi
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
