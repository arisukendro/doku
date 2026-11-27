#!/bin/bash
set -e

# Pastikan folder penting di writable ada
mkdir -p /var/www/html/writable/cache \
         /var/www/html/writable/logs \
         /var/www/html/writable/session \
         /var/www/html/writable/debugbar

# Set permission agar web server (www-data) bisa menulis ke writable dan uploads
chmod -R 777 /var/www/html/writable /var/www/html/public/uploads 2>/dev/null || true

exec apache2-foreground "$@"
