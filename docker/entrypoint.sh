#!/bin/sh
set -e

cd /var/www/html

# Render containers have a writable but ephemeral filesystem.
mkdir -p storage/app/public/capsules \
         storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true
chmod -R ug+rwX storage bootstrap/cache 2>/dev/null || true

# Drop stale cached config/routes/views that may have been baked into the image.
php artisan optimize:clear

# Link the public storage directory (ignore "already exists" on rebuilds).
php artisan storage:link || true

# Apply migrations using the DB_* env vars configured in Render.
php artisan migrate --force

# Start Apache in the foreground so Render can detect the web process.
exec apache2-foreground
