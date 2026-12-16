#!/usr/bin/env sh
set -e

# Bind Apache to Railway's dynamic PORT (default 8080)
PORT="${PORT:-8080}"
sed -ri "s/Listen [0-9]+/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage directories & symlink exist
mkdir -p storage/app/public storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
php artisan storage:link --force >/dev/null 2>&1 || true

# Run database migrations first (cache table is created by migrations) (non-fatal if DB not attached yet)
if [ -n "${DB_HOST:-}" ] || [ -n "${DATABASE_URL:-}" ] || [ -n "${MYSQLHOST:-}" ]; then
    php artisan migrate --force || echo "Warning: migration skipped or failed"
fi

# Clear & optimize Laravel caches
php artisan optimize:clear || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Start Apache in foreground
exec apache2-foreground
