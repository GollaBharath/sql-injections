#!/bin/sh
# This script executes after the MySQL temporary server has started.

# Define flag value, defaulting if the environment variable is not set.
FLAG_VALUE=${SECRET_FLAG_VALUE:-FLAG-STATIC-DEFAULT}

# Credentials come from the docker-compose.yml environment variables:
# Host: localhost (temporary server)
# User: root
# Password: rootpass
# Database: labdb

# 1. Generate the SQL content by substituting the placeholder.
SQL_CONTENT=$(
    sed 's|__FLAG_VALUE__|'"$FLAG_VALUE"'|g' /docker-entrypoint-initdb.d/seed.sql.template
)

# 2. Pipe the generated content directly into the MySQL client.
echo "$SQL_CONTENT" | mysql -h localhost -uroot -prootpass labdb