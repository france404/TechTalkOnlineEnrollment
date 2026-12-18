#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-10000}"
sed -i "s/listen 10000;/listen ${PORT};/" /etc/nginx/http.d/default.conf

cd /var/www/html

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
