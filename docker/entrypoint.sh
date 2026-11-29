#!/bin/sh
set -e
until php -r 'try { new PDO("mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT"), getenv("DB_USERNAME"), getenv("DB_PASSWORD")); } catch (Exception $e) { exit(1); }'; do echo "waiting for db..."; sleep 2; done
php artisan package:discover --ansi || true
php artisan migrate --force
php artisan storage:link || true
exec "$@"
