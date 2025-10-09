#!/bin/sh

# Wait for the database to come up.
# Use the credentials from docker-compose.yml to connect.
until mysqladmin ping -h "db" -u "root" -p"rootpass" --silent; do
  echo "waiting for db..."
  sleep 1
done

# Start PHP-FPM in the background.
/usr/local/sbin/php-fpm &

# Wait a moment for FPM to bind to the port.
sleep 1

# Start NGINX in the foreground.
exec nginx -g "daemon off;"