#!/usr/bin/env bash
# Dijalankan sekali setiap kali dev container dibuat.
set -euo pipefail
cd "$(dirname "$0")/.."

composer install --no-interaction

# .env yang sudah ada tidak diubah.
if [ ! -f .env ]; then
    cp .env.example .env
    sed -i 's/^DB_PASSWORD=.*/DB_PASSWORD=root/' .env
    php artisan key:generate
fi

# Seeder hanya untuk database baru, agar data yang sudah diubah tidak tertimpa.
if php artisan migrate:status >/dev/null 2>&1; then
    php artisan migrate --force
else
    php artisan migrate --seed --force
fi

[ -e public/storage ] || php artisan storage:link
