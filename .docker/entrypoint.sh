#!/bin/sh

# Set the correct port for Apache
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Cache configurations (but don't fail if they do)
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true

# Check if migrations need to run
if [ "$DB_CONNECTION" = "sqlite" ] || [ -z "$DB_CONNECTION" ]; then
    if [ ! -f database/database.sqlite ]; then
        echo "Creating database/database.sqlite..."
        touch database/database.sqlite
        chown www-data:www-data database/database.sqlite
    fi
fi

if [ "$RUN_MIGRATIONS" = "true" ]; then
    echo "Running migrations..."
    php artisan migrate --force
fi

# Optimization for Inertia
php artisan wayfinder:generate || true

# Start Apache in foreground
echo "Starting Apache on port ${PORT}..."
exec apache2-foreground
