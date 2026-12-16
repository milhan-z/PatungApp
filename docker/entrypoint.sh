#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-7860}"

if [ -w /etc/apache2/ports.conf ] && ! grep -q "^Listen ${PORT}$" /etc/apache2/ports.conf; then
    echo "Listen ${PORT}" > /etc/apache2/ports.conf
fi

if [ -w /etc/apache2/sites-available/000-default.conf ] && ! grep -q "<VirtualHost \*:${PORT}>" /etc/apache2/sites-available/000-default.conf; then
    sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

mkdir -p \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data storage bootstrap/cache
fi

php artisan storage:link --force || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

if [ "${RESET_DEMO_DATA:-false}" = "true" ]; then
    # Hanya untuk server demo: kosongkan database lalu isi ulang data demo.
    php artisan migrate:fresh --seed --force
elif [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_DEMO_SEED:-false}" = "true" ]; then
    USER_COUNT=$(php -r "require 'vendor/autoload.php'; \$app = require 'bootstrap/app.php'; \$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); echo \App\Models\User::count();")
    if [ "${USER_COUNT}" = "0" ]; then
        php artisan db:seed --force
    fi
fi

# Kalau container jalan sebagai root (mis. Railway dengan volume), file cache dari
# perintah artisan di atas dimiliki root. Serahkan lagi ke www-data supaya Apache bisa menulis.
if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data storage bootstrap/cache
fi

# mod_php hanya jalan dengan mpm_prefork. Pastikan MPM lain tidak ikut aktif,
# karena Apache menolak start kalau ada dua MPM ("More than one MPM loaded").
if [ -w /etc/apache2/mods-enabled ]; then
    rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
fi

exec apache2-foreground
