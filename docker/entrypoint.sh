#!/bin/sh
set -e

cd /var/www/html

# Render's container filesystem is writable but ephemeral; make sure Laravel's
# runtime directories exist on every boot.
mkdir -p storage/app/public/capsules \
         storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

# Recreate the public/storage symlink (the host copy is excluded by .dockerignore).
php artisan storage:link --force || true

# Apply migrations using the DATABASE_URL / DB_* env vars set in Render.
php artisan migrate --force

# Hand off to Apache (the Docker CMD).
exec "$@"
