# Gói cơ sở dữ liệu MySQL/MariaDB

File `sim_viettel.sql` chứa toàn bộ cấu trúc bảng, khóa chính, khóa ngoại, chỉ mục và dữ liệu mẫu của hệ thống.

## Nhập bằng phpMyAdmin

1. Bật **MySQL** trong XAMPP.
2. Mở `http://localhost/phpmyadmin`.
3. Tạo database rỗng tên `sim_viettel`, collation `utf8mb4_unicode_ci` (có thể bỏ qua vì file SQL cũng có lệnh tạo database).
4. Chọn **Import/Nhập**, chọn file `database/sql/sim_viettel.sql`.
5. Nhấn **Import/Thực hiện**.
6. Cấu hình `.env` dùng `DB_DATABASE=sim_viettel`.

File SQL có lệnh `DROP TABLE IF EXISTS` cho từng bảng. Chỉ nhập vào database demo hoặc database rỗng; hãy sao lưu trước nếu database đang có dữ liệu cần giữ.

Sau khi nhập SQL, chạy bộ cài với tùy chọn bỏ qua migration/seeder:

```bash
# Linux/macOS
bash scripts/setup-linux-macos.sh --skip-db
```

```bat
:: Windows/XAMPP
scripts\setup-xampp-windows.bat --skip-db
```

## Cách khuyến nghị khi phát triển

Không bắt buộc nhập SQL. Có thể tạo dữ liệu trực tiếp từ mã nguồn:

```bash
php artisan migrate:fresh --seed
```

Lệnh trên xóa toàn bộ bảng hiện tại rồi tạo lại dữ liệu demo mới.
