# Triển khai lên hosting chia sẻ

Yêu cầu: PHP 8.4.1 trở lên, MySQL/MariaDB, Apache có `mod_rewrite`.

> Không commit `.env`, mật khẩu hosting, mật khẩu ứng dụng Gmail hoặc bản sao database thật.

## 1. Build trên máy

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan key:generate --show
```

## 2. Tạo `.env` trên hosting

Sao chép từ `.env.example`, dán khóa vừa tạo vào `APP_KEY`, rồi sửa:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://ten-mien
LOG_LEVEL=error
QUEUE_CONNECTION=sync
PUBLIC_DISK_ROOT=public
DB_HOST=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
```

Để gửi email quên mật khẩu, bật các dòng `MAIL_*` mẫu trong `.env.example`.

## 3. Database và mã nguồn

1. Nhập `database/sql/sim_viettel.sql` bằng phpMyAdmin (chỉ lần đầu, nhập lại sẽ mất dữ liệu).
2. Tải mã nguồn, `vendor` và `public/build` lên thư mục web. Bỏ `node_modules`, `.git`, `tests`.
3. `.htaccess` ở thư mục gốc chuyển truy cập vào `public` và chặn `.env`.

## 4. Kiểm tra

- Mở `/.env`: phải báo 403 hoặc 404.
- Đổi mật khẩu mọi tài khoản mẫu, vì mật khẩu mẫu công khai trong README.
- Thử đăng nhập, đặt hàng, tải ảnh đại diện và quên mật khẩu.
