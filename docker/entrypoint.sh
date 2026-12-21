#!/bin/bash

echo "Starting Laravel bootstrap process..."

# Generate application key if missing
php artisan key:generate --ansi

# Clear and cache config
php artisan config:clear
php artisan config:cache

# Run migrations (optional, comment out if not desired)
php artisan migrate --force

# Create storage symlink
php artisan storage:link || echo "Symlink already exists or failed"

# Start cron
service cron start

# PHP-FPM is managed by Supervisor; do not start it here to avoid a port conflict.

# Start Supervisor
echo "Starting Supervisor..."
exec /usr/bin/supervisord -n -c /etc/supervisor/conf.d/supervisord.conf

