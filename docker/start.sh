#!/bin/sh
set -eu
: "${APP_KEY:?APP_KEY must be set in Railway variables}"
: "${PORT:=8080}"
export PORT
mkdir -p "${PRIVATE_STORAGE_PATH:-/data/private}" storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data "${PRIVATE_STORAGE_PATH:-/data/private}" storage bootstrap/cache
frankenphp validate --config /etc/frankenphp/Caddyfile --adapter caddyfile
php docker/initialize-db.php
php artisan config:cache --no-ansi
php artisan migrate --force --no-ansi
if [ "${SEED_DEMO:-false}" = "true" ]; then php artisan db:seed --force --no-ansi; fi
php artisan route:cache --no-ansi
php artisan view:cache --no-ansi
exec frankenphp run --config /etc/frankenphp/Caddyfile --adapter caddyfile
