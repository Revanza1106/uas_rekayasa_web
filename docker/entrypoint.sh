#!/usr/bin/env bash
set -e

DB_NAME="${DB_DATABASE:-db_uas_251011700402}"
DB_USER="${DB_USERNAME:-uas_user}"
DB_PASS="${DB_PASSWORD:-uas_password}"

mkdir -p /var/run/mysqld
chown -R mysql:mysql /var/run/mysqld /var/lib/mysql

# Initialize MariaDB data directory if needed
if [ ! -d "/var/lib/mysql/mysql" ]; then
    echo "[init] Initializing MariaDB data directory..."
    mariadb-install-db --user=mysql --datadir=/var/lib/mysql > /dev/null
fi

echo "[init] Starting temporary MariaDB..."
mariadbd --user=mysql --datadir=/var/lib/mysql --skip-networking --socket=/var/run/mysqld/mysqld.sock &
MYSQL_PID=$!

# Wait for MariaDB to be ready
for i in {1..30}; do
    if mariadb-admin --socket=/var/run/mysqld/mysqld.sock ping --silent 2>/dev/null; then
        break
    fi
    echo "[init] Waiting for MariaDB... ($i)"
    sleep 1
done

echo "[init] Creating database and user..."
mariadb --socket=/var/run/mysqld/mysqld.sock -uroot <<SQL
CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '${DB_USER}'@'127.0.0.1' IDENTIFIED BY '${DB_PASS}';
CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';
GRANT ALL PRIVILEGES ON \`${DB_NAME}\`.* TO '${DB_USER}'@'127.0.0.1';
GRANT ALL PRIVILEGES ON \`${DB_NAME}\`.* TO '${DB_USER}'@'localhost';
FLUSH PRIVILEGES;
SQL

# Prepare Laravel .env for container
cd /var/www/html
if [ ! -f .env ]; then
    cp .env.example .env
fi

# Ensure required env values
set_env() {
    local key="$1" value="$2"
    if grep -q "^${key}=" .env; then
        sed -i "s|^${key}=.*|${key}=${value}|" .env
    else
        echo "${key}=${value}" >> .env
    fi
}

set_env "APP_NAME" "CRUD_UAS_251011700402"
set_env "APP_ENV" "production"
set_env "APP_DEBUG" "false"
set_env "APP_URL" "http://localhost:8080"
set_env "DB_CONNECTION" "mysql"
set_env "DB_HOST" "127.0.0.1"
set_env "DB_PORT" "3306"
set_env "DB_DATABASE" "${DB_NAME}"
set_env "DB_USERNAME" "${DB_USER}"
set_env "DB_PASSWORD" "${DB_PASS}"
set_env "SESSION_DRIVER" "file"
set_env "CACHE_STORE" "file"
set_env "QUEUE_CONNECTION" "sync"

php artisan key:generate --force --no-interaction

echo "[init] Preparing storage directories..."
mkdir -p storage/app/public/produks storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

echo "[init] Running migrations and seed..."
php artisan package:discover --ansi || true
php artisan storage:link --force || true
php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction
php artisan config:clear || true
php artisan cache:clear || true
php artisan route:clear || true
php artisan view:clear || true

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

echo "[init] Stopping temporary MariaDB..."
mariadb-admin --socket=/var/run/mysqld/mysqld.sock -uroot shutdown || kill "$MYSQL_PID" || true
sleep 2

echo "[init] Starting services via supervisord..."
exec "$@"
