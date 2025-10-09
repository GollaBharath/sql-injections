FROM php:8.1-fpm-alpine

# 1. Install Nginx and MySQL client tool
RUN apk add --no-cache nginx mariadb-client \
    # 2. Install extensions required by index.php
    && docker-php-ext-install mysqli pdo pdo_mysql \
    # 3. Clean up apk cache for smaller final size
    && rm -rf /var/cache/apk/*

# Copy the custom NGINX configuration over the default main config file
COPY --chown=www-data:www-data nginx.conf /etc/nginx/nginx.conf
# Copy the application files
COPY --chown=www-data:www-data . /var/www/html/

EXPOSE 80 9000