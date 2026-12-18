#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-10000}"
sed -i "s/listen 10000;/listen ${PORT};/" /etc/nginx/http.d/default.conf

cd /var/www/html

if [ -z "${DB_URL:-}" ] && [ -n "${DATABASE_URL:-}" ]; then
    export DB_URL="${DATABASE_URL}"
fi

if [ "${DB_CONNECTION:-}" = "pgsql" ] && [ -z "${DB_URL:-}" ]; then
    echo "Missing DB_URL. Set it to the Render Postgres Internal Database URL."
    exit 1
fi

php artisan migrate --force
php artisan db:seed --class=Database\\Seeders\\AdminUserSeeder --force

PROGRAM_COUNT="$(php artisan tinker --execute 'echo App\Models\TrainingProgram::query()->count();')"
if [ "${PROGRAM_COUNT}" = "0" ]; then
    php artisan db:seed --force
fi

php artisan storage:link || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec /usr/bin/supervisord -n -c /etc/supervisord.conf
