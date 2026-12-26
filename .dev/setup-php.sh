#!/usr/bin/env bash
# Re-installs PHP + extensions when the container rootfs is reset.
set -u
if command -v php >/dev/null 2>&1; then
    echo "php already available: $(php -v | head -1)"
    exit 0
fi
sudo apt-get update -qq >/dev/null 2>&1
sudo DEBIAN_FRONTEND=noninteractive apt-get install -y -qq \
    php-cli php-mbstring php-xml php-sqlite3 php-curl php-intl php-zip >/dev/null 2>&1
php -v | head -1
