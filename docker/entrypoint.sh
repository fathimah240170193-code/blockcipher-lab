#!/bin/sh
set -e

PORT="${PORT:-8080}"

# Bind Apache to platform-provided $PORT (Render / Railway)
sed -i "s/Listen 80/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure SQLite file exists if sqlite is configured
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    mkdir -p /var/www/html/database
    touch /var/www/html/database/database.sqlite
    chown www-data:www-data /var/www/html/database/database.sqlite
fi

# Require APP_KEY in production (or generate warning-safe ephemeral key only if explicitly empty)
if [ -z "${APP_KEY}" ]; then
    echo "WARNING: APP_KEY is not set; generating temporary key for this container startup."
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
