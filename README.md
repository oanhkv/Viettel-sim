# Viettel SIM Store

Hệ thống thương mại điện tử kinh doanh SIM số Viettel được xây dựng bằng **Laravel 13**, mô hình **MVC**, Blade, Tailwind CSS và REST API. Dự án có đầy đủ website khách hàng, trung tâm quản trị, quản lý kho theo từng SIM, dữ liệu mẫu và tích hợp thanh toán VNPAY/MoMo.

> Đây là sản phẩm phục vụ đồ án phân tích, thiết kế và xây dựng hệ thống. Tên thương hiệu, dữ liệu và thông tin liên hệ trong môi trường demo chỉ mang tính minh họa.

## 1. Chức năng nổi bật

### Website khách hàng

- Trang chủ thương mại điện tử, danh mục và SIM nổi bật.
- Kho SIM có tìm kiếm, lọc đầu số, loại SIM, dạng số, khoảng giá và sắp xếp.
- Chi tiết SIM, gói cước, dung lượng, phí tháng, SIM liên quan.
- Giỏ hàng lưu theo phiên làm việc.
- Checkout cho khách vãng lai hoặc thành viên.
- Mã giảm giá, tính phí vận chuyển và kiểm tra dữ liệu đầu vào.
- COD, VNPAY, MoMo; có chế độ mô phỏng để thuyết trình không cần tài khoản cổng thanh toán.
- Đăng ký, đăng nhập, tài khoản cá nhân và lịch sử đơn hàng.

### Trung tâm quản trị

- Dashboard doanh thu, đơn chờ xử lý, SIM sẵn sàng và tồn kho theo điểm.
- CRUD SIM, giá bán, ICCID, gói cước, trạng thái và kho lưu trữ.
- Quản lý đơn hàng và quy trình xử lý.
- Khi hủy đơn, SIM đang giữ được tự động trả về kho và ghi nhật ký tồn kho.
- Quản lý khách hàng, nhân sự, vai trò và trạng thái tài khoản.
- Quản lý kho và người phụ trách.
- Cấu hình thông tin hệ thống.
- Nhật ký thao tác cho các thay đổi quan trọng.

### API v1

- `GET /api/v1/categories`
- `GET /api/v1/sims`
- `GET /api/v1/sims/{phone_number}`
- `POST /api/v1/orders`

API sử dụng Laravel Resource, validation riêng, HTTP status chuẩn và rate limit.

## 2. Công nghệ

| Thành phần | Công nghệ |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Kiến trúc | MVC, Action, Service, Eloquent ORM |
| Frontend | Blade, Tailwind CSS 4, Vite |
| CSDL | SQLite mặc định; tương thích MySQL 8 |
| API | REST API v1, JSON Resource |
| Thanh toán | VNPAY HMAC-SHA512, MoMo HMAC-SHA256 |
| Kiểm thử | PHPUnit 12 |
| Bảo mật | CSRF, session, hash mật khẩu, validation, rate limit, RBAC |

## 3. Cài đặt nhanh

### Yêu cầu

- PHP 8.3 trở lên và các extension thông dụng của Laravel.
- Composer 2.
- Node.js 20 trở lên và npm.

### Chạy với SQLite

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm install --ignore-scripts
npm run build
php artisan serve
```

Truy cập `http://127.0.0.1:8000`.

### Tài khoản mẫu

| Quyền | Email | Mật khẩu |
|---|---|---|
| Quản trị viên | `admin@viettel-sim.vn` | `Admin@123` |
| Quản lý | `manager@viettel-sim.vn` | `Manager@123` |

Seeder còn tạo nhân viên, 12 khách hàng, 30 SIM Viettel, 3 kho, đơn hàng, thanh toán, coupon và cấu hình mẫu.

## 4. Chạy với MySQL

Khởi động MySQL và Adminer bằng Docker:

```bash
docker compose up -d
```

Sau đó chỉnh `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=viettel_sim_store
DB_USERNAME=viettel
DB_PASSWORD=secret
```

Chạy:

```bash
php artisan config:clear
php artisan migrate:fresh --seed
```

Adminer chạy tại `http://127.0.0.1:8080`, máy chủ CSDL trong Adminer là `mysql`.

## 5. Thanh toán

Mặc định:

```dotenv
PAYMENT_DEMO_MODE=true
```

Chế độ này mở màn hình mô phỏng VNPAY/MoMo và vẫn chạy đầy đủ quy trình tạo payment, xác nhận giao dịch, cập nhật đơn hàng và xuất kho.

Để dùng sandbox thật:

```dotenv
PAYMENT_DEMO_MODE=false

VNPAY_TMN_CODE=
VNPAY_HASH_SECRET=
VNPAY_PAYMENT_URL=https://sandbox.vnpayment.vn/paymentv2/vpcpay.html

MOMO_PARTNER_CODE=
MOMO_ACCESS_KEY=
MOMO_SECRET_KEY=
MOMO_ENDPOINT=https://test-payment.momo.vn/v2/gateway/api/create
```

Khi dùng cổng thật, `APP_URL` phải là URL HTTPS công khai để cổng thanh toán gọi được return URL/IPN.

## 6. Ví dụ API

### Tìm SIM

```http
GET /api/v1/sims?search=6868&prefix=098&type=prepaid&min_price=500000&max_price=5000000
Accept: application/json
```

### Tạo đơn

```http
POST /api/v1/orders
Accept: application/json
Content-Type: application/json

{
  "sim_ids": [10],
  "customer_name": "Nguyễn Văn An",
  "customer_email": "an@example.com",
  "customer_phone": "0987654321",
  "province": "TP. Hồ Chí Minh",
  "district": "Quận 1",
  "ward": "Phường Bến Nghé",
  "address_line": "123 Nguyễn Huệ",
  "coupon_code": "VIETTEL100",
  "payment_method": "vnpay"
}
```

## 7. Kiểm thử và chuẩn hóa mã nguồn

```bash
vendor/bin/pint --format agent
php artisan test --compact
composer audit
npm audit
```

Các test bao phủ catalog, checkout, phân quyền admin, CRUD SIM, API, chữ ký VNPAY/MoMo, callback thanh toán và nghiệp vụ trả SIM về kho khi hủy đơn.

## 8. Cấu trúc quan trọng

```text
app/
├── Actions/                  # Tạo đơn, hoàn tất thanh toán, đổi trạng thái
├── Enums/                    # Trạng thái và vai trò có kiểu dữ liệu rõ ràng
├── Http/
│   ├── Controllers/          # Web, Admin và API v1
│   ├── Middleware/           # Kiểm tra vai trò
│   ├── Requests/             # Validation
│   └── Resources/            # JSON API response
├── Models/                   # Eloquent model và quan hệ
└── Services/
    ├── CartService.php
    └── Payments/             # VNPAY, MoMo, PaymentManager
database/
├── migrations/
├── factories/
└── seeders/
resources/views/
├── admin/
├── account/
├── catalog/
├── checkout/
└── layouts/
```

Tài liệu phân tích chi tiết, use case, kiến trúc, ERD và mô tả bảng nằm tại [`docs/PHAN_TICH_THIET_KE.md`](docs/PHAN_TICH_THIET_KE.md). Tài liệu API nằm tại [`docs/API.md`](docs/API.md).
