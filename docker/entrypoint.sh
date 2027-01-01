#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-10000}"
DB_NAME="${DB_NAME:-app}"
DB_USER="${DB_USER:-portfolio}"
DB_PASSWORD="${DB_PASSWORD:-portfolio}"
SOCKET="/run/mysqld/mysqld.sock"

mkdir -p /run/mysqld
chown mysql:mysql /run/mysqld

if [ ! -d /var/lib/mysql/mysql ]; then
  mariadb-install-db --user=mysql --datadir=/var/lib/mysql >/dev/null
fi
chown -R mysql:mysql /var/lib/mysql

mariadbd --user=mysql --datadir=/var/lib/mysql --socket="$SOCKET" --pid-file=/run/mysqld/mysqld.pid &
DB_PID=$!

for _ in $(seq 1 60); do
  if mariadb --socket="$SOCKET" -u root -e "SELECT 1" >/dev/null 2>&1; then break; fi
  sleep 0.5
done
if ! mariadb --socket="$SOCKET" -u root -e "SELECT 1" >/dev/null 2>&1; then
  echo "MariaDB did not start" >&2
  exit 1
fi

mariadb --socket="$SOCKET" -u root <<SQL
CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASSWORD}';
ALTER USER '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASSWORD}';
GRANT ALL PRIVILEGES ON \`${DB_NAME}\`.* TO '${DB_USER}'@'localhost';
FLUSH PRIVILEGES;
SQL

if [ -f /usr/local/share/seed.sql ] && [ ! -f "/var/lib/mysql/.seed-${DB_NAME}" ]; then
  echo "Importing seed database ${DB_NAME}..."
  mariadb --socket="$SOCKET" -u root "${DB_NAME}" < /usr/local/share/seed.sql
  touch "/var/lib/mysql/.seed-${DB_NAME}"
  chown mysql:mysql "/var/lib/mysql/.seed-${DB_NAME}"
  echo "Seed import done."
fi

sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

STOPPING=0
shutdown() {
  STOPPING=1
  kill -TERM "${APACHE_PID:-}" 2>/dev/null || true
  mariadb-admin --socket="$SOCKET" -u root shutdown 2>/dev/null || kill -TERM "$DB_PID" 2>/dev/null || true
  wait "${APACHE_PID:-}" 2>/dev/null || true
  wait "$DB_PID" 2>/dev/null || true
}
trap shutdown TERM INT

apache2-foreground &
APACHE_PID=$!

# If either Apache or MariaDB exits, stop the container.
wait -n "$APACHE_PID" "$DB_PID" || true
if [ "$STOPPING" = 1 ]; then exit 0; fi
echo "A process exited; shutting down." >&2
shutdown
exit 1
