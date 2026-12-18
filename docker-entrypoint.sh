#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure APP_KEY is a consistent 32-byte base64 Laravel key across restarts
if [ -z "$APP_KEY" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", "moviebox-render-key", true));')"
elif [ "${#APP_KEY}" -ne 32 ] && [[ "$APP_KEY" != base64:* ]]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(hash("sha256", getenv("APP_KEY"), true));')"
fi

mkdir -p storage/framework/sessions storage/framework/views storage/framework/cache/data storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

if [ ! -e public/storage ]; then
    php artisan storage:link || true
fi

php artisan migrate --force

# Seed initial demo users & movies if database is empty
MOVIE_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo App\Models\Movie::count();" 2>/dev/null || echo "0")
if [ "$MOVIE_COUNT" = "0" ]; then
    php artisan db:seed --force || true
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
