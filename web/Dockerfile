# Use a lightweight Alpine base image with PHP-FPM
FROM php:8.1-fpm-alpine

# Install nginx, the sqlite command-line tool, and the correct PHP driver
RUN apk update && apk add --no-cache \
    nginx \
    sqlite \
    php-pdo_sqlite

# Copy Nginx configuration from the build context (the 'web' directory)
COPY nginx.conf /etc/nginx/nginx.conf

# Copy all other app files from the build context
COPY . /var/www/html

# Copy the entrypoint script and make it executable
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Expose port 80 for Nginx
EXPOSE 80

# Use the entrypoint script to start services
ENTRYPOINT ["entrypoint.sh"]