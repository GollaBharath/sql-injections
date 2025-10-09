FROM php:8.1-apache

# Install system packages needed for extensions
RUN apt-get update \
  && apt-get install -y --no-install-recommends default-mysql-client libzip-dev unzip \
  && rm -rf /var/lib/apt/lists/*

# Enable mysqli and pdo_mysql
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copy app files
COPY --chown=www-data:www-data . /var/www/html/

RUN a2enmod rewrite

EXPOSE 80
