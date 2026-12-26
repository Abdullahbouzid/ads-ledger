#!/usr/bin/env bash
# Reinstalls the PHP runtime and starts the demo server (the container may reset /usr).
set -e
sudo apt-get update -qq
sudo DEBIAN_FRONTEND=noninteractive apt-get install -y -qq \
  php-cli php-sqlite3 php-mbstring php-xml php-curl php-zip php-intl
cd "$(dirname "$0")/.."
[ -f database/database.sqlite ] || { touch database/database.sqlite; php artisan migrate --seed --force; }
setsid nohup php artisan serve --host=0.0.0.0 --port=12000 > storage/logs/serve.log 2>&1 &
echo "server started on :12000"
