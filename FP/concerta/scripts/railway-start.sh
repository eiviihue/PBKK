#!/usr/bin/env sh
set -e

if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
  mkdir -p /app/database
  touch /app/database/database.sqlite
fi

php artisan migrate --force

# Seed initial K-Pop catalog & demo roles only if events table is empty
php artisan tinker --execute="if (\App\Models\Event::count() === 0) { \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'ConcertaSeeder', '--force' => true]); }"

php artisan config:cache
php artisan view:cache

exec php -S 0.0.0.0:${PORT:-8080} -t /app/public
