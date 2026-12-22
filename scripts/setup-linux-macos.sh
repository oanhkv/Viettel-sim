#!/usr/bin/env bash

set -Eeuo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

SKIP_DATABASE=false
if [[ "${1:-}" == "--skip-db" ]]; then
    SKIP_DATABASE=true
fi

for command_name in php composer node npm; do
    if ! command -v "$command_name" >/dev/null 2>&1; then
        echo "Thiếu ${command_name}. Hãy cài đầy đủ PHP 8.3+, Composer 2 và Node.js 20+."
        exit 1
    fi
done

if ! php -r "exit(version_compare(PHP_VERSION, '8.3.0', '>=') ? 0 : 1);"; then
    echo "PHP hiện tại là $(php -r 'echo PHP_VERSION;'). Dự án yêu cầu PHP 8.3 trở lên."
    exit 1
fi

if [[ ! -f .env ]]; then
    cp .env.example .env
    echo "Đã tạo .env từ .env.example."
fi

echo "Cài thư viện PHP..."
composer install --no-interaction --prefer-dist

echo "Cài thư viện giao diện..."
npm ci

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force
fi

php artisan config:clear

if [[ ! -e public/storage ]]; then
    php artisan storage:link
fi

if [[ "$SKIP_DATABASE" == false ]]; then
    echo "Khởi tạo cấu trúc và dữ liệu mẫu..."
    php artisan migrate --seed --force
else
    echo "Bỏ qua migration/seeder vì đã chọn --skip-db."
fi

echo "Biên dịch giao diện..."
npm run build

echo
echo "Cài đặt hoàn tất."
echo "Chạy website bằng: php artisan serve --host=127.0.0.1 --port=8001"
echo "Mở: http://127.0.0.1:8001"
