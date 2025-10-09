#!/bin/sh
# wait for db to come up
until mysqladmin ping -h db --silent; do
  echo "waiting for db..."
  sleep 1
done

# Start PHP-FPM in the background (&).
/usr/local/sbin/php-fpm &

# Wait a moment for FPM to fully bind to the port
sleep 1

# Start NGINX in the foreground. This should now be the only process left running.
exec nginx -g "daemon off;"