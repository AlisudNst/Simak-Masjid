
#!/bin/sh

set -eu

# Render menyediakan port melalui environment variable PORT.
PORT="${PORT:-10000}"

# Sesuaikan konfigurasi HTTP Apache.
sed -i "s/^Listen 80$/Listen ${PORT}/" /etc/apache2/ports.conf

sed -i \
    "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/" \
    /etc/apache2/sites-available/000-default.conf

# Jalankan Apache.
exec apache2-foreground
