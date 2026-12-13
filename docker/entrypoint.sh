#!/bin/sh

set -eu

if [ "${1:-}" = "apache2-foreground" ]; then

    PORT="${PORT:-10000}"

    sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf

    sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" \
        /etc/apache2/sites-available/000-default.conf

   php artisan config:cache

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${PROVISION_ADMIN:-false}" = "true" ]; then
    php artisan support:provision-admin
fi

php artisan view:cache
fi

exec "$@"