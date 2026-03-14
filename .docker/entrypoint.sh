#!/bin/sh

# Set the correct port for Apache
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost \*:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Prepare Laravel caches without depending on frontend assets
php artisan config:cache || true
php artisan route:cache || true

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
    php artisan migrate --force --seed
fi

# Start Apache in foreground
echo "Starting Apache on port ${PORT}..."
exec apache2-foreground
