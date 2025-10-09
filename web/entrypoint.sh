#!/bin/sh
# wait for db to come up
until mysqladmin ping -h db --silent; do
  echo "waiting for db..."
  sleep 1
done

# start apache
exec docker-php-entrypoint apache2-foreground
