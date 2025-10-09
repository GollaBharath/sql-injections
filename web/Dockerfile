FROM php:8.1-fpm-alpine

# 1. Install Nginx and MySQL client tool
RUN apk add --no-cache nginx mariadb-client \
    # 2. Install PHP extensions
    && docker-php-ext-install mysqli pdo pdo_mysql \
    # 3. Clean up apk cache
    && rm -rf /var/cache/apk/*

# 4. Copy the custom NGINX server configuration into the correct directory.
COPY app.conf /etc/nginx/conf.d/default.conf

# 5. Copy the entrypoint script and make it executable
COPY entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# 6. Copy the application files
COPY . /var/www/html/

# 7. Expose ports
EXPOSE 80 9000

# 8. Tell the container to run your script on start
ENTRYPOINT ["entrypoint.sh"]