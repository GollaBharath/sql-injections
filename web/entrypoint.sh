#!/bin/sh

# Exit on error and print each command
set -ex

DB_FILE="/var/www/html/lab.db"
FLAG_VALUE=${SECRET_FLAG_VALUE:-FLAG-STATIC-DEFAULT}

# Check if the database file already exists.
if [ ! -f "$DB_FILE" ]; then
  echo ">>> DATABASE NOT FOUND. Seeding a new database..."

  sqlite3 $DB_FILE "
  BEGIN TRANSACTION;
  CREATE TABLE users (
    id INTEGER PRIMARY KEY,
    username TEXT,
    email TEXT,
    password TEXT,
    secret_flag TEXT
  );
  INSERT INTO users (username, email, password, secret_flag) VALUES
  ('alice', 'alice@example.com', 'alicepass', 'NO_FLAG'),
  ('bob', 'bob@example.com', 'bobpass', '${FLAG_VALUE}'),
  ('charlie', 'charlie@example.com', 'charliepass', 'NO_FLAG'),
  ('dave', 'dave@example.com', 'davepass', 'NO_FLAG'),
  ('eve', 'eve@example.com', 'evepass', 'NO_FLAG');
  COMMIT;
  "
  echo ">>> DATABASE SEEDED SUCCESSFULLY WITH 5 USERS."
else
  echo ">>> Database file already exists. Skipping seed."
fi

echo ">>> Setting file permissions..."
chown -R www-data:www-data /var/www/html

echo ">>> Starting services..."
# Start php-fpm in the background
php-fpm &

# Start nginx in the foreground (this keeps the container alive)
exec nginx -g 'daemon off;'