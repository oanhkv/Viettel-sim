# Viettel SIM Store

Website thương mại điện tử kinh doanh SIM số Viettel, xây dựng bằng **PHP 8.3+ / Laravel 13** theo kiến trúc **MVC**, Blade, Tailwind CSS và REST API. Hệ thống gồm website bán hàng, trung tâm quản trị, RBAC đa vai trò, quản lý kho theo từng SIM, CMS, tin tức, khuyến mại, hội viên/VIP, thông báo, chăm sóc khách hàng và thanh toán VNPAY/MoMo.

> Dự án phục vụ đồ án phân tích, thiết kế và xây dựng hệ thống. Thương hiệu, dữ liệu, đường dẫn mạng xã hội và thông tin liên hệ trong bản demo chỉ mang tính minh họa.

## 1. Kiến trúc và công nghệ

| Thành phần | Công nghệ |
|---|---|
| Backend | PHP 8.3+, Laravel 13 |
| Kiến trúc | MVC + Action + Service + Eloquent ORM |
| Frontend | Blade, Tailwind CSS 4, Vite, responsive UI |
| CSDL | SQLite cho demo; MySQL 8/MariaDB và XAMPP tương thích |
| API | REST API v1, Form Request, JSON Resource, rate limiting |
| Phân quyền | RBAC nhiều-nhiều: User ↔ Role ↔ Permission |
| Thanh toán | COD, VNPAY HMAC-SHA512, MoMo HMAC-SHA256, chế độ demo |
| Thông báo | Laravel Database Notifications, tùy chọn in-app/email/SMS/Zalo |
| Kiểm thử | PHPUnit 12, Feature/Unit tests |
| Bảo mật | CSRF, password hash, validation, signed URL, transaction, row lock, RBAC |

Dự án **đúng mô hình MVC của Laravel**:

- **Model**: `app/Models` quản lý dữ liệu, quan hệ và quy tắc truy vấn.
- **View**: `resources/views` chứa giao diện Blade cho khách hàng và quản trị.
- **Controller**: `app/Http/Controllers` tiếp nhận request, điều phối nghiệp vụ và trả response.
- Nghiệp vụ phức tạp được tách sang `app/Actions` và `app/Services` để controller gọn, dễ kiểm thử và bảo trì.

## 2. Chức năng website khách hàng

- Trang chủ thương mại điện tử với banner, thanh thông báo, danh mục, SIM nổi bật, bộ sưu tập Lộc Phát/Thần Tài/Tứ Quý/Dễ Nhớ, tin tức và khuyến mại.
- Kho SIM: tìm kiếm số, lọc đầu số, loại SIM, dạng số, khoảng giá, danh mục và sắp xếp.
- Chi tiết SIM: giá, giá gốc, gói cước, data, thoại, phí tháng, dạng số và SIM liên quan.
- Giỏ hàng lưu theo phiên; kiểm tra trạng thái SIM trước khi đặt.
- Checkout cho khách vãng lai hoặc thành viên; coupon, phí giao hàng, ghi chú.
- Thanh toán COD, VNPAY, MoMo; có màn hình mô phỏng để thuyết trình không cần tài khoản cổng thanh toán.
- Đăng ký, đăng nhập, tài khoản, lịch sử và chi tiết đơn hàng.
- Trung tâm thông báo: xem, đánh dấu đã đọc, cấu hình kênh nhận.
- Trang thành viên: hạng hiện tại, điểm, quyền lợi, tiến độ nâng hạng và lịch sử điểm.
- Tin tức, chương trình khuyến mại và landing content do admin quản trị.
- Gửi yêu cầu hỗ trợ; thành viên xem hội thoại và phản hồi trực tiếp.
- Nút liên hệ Zalo OA/Messenger lấy từ cấu hình hệ thống.

## 3. Chức năng trung tâm quản trị

- Dashboard doanh thu, đơn chờ xử lý, SIM sẵn sàng và thống kê kho.
- Quản lý SIM: số thuê bao, SKU, ICCID, đầu số, dạng số, loại SIM, gói cước, giá vốn/giá bán, kho và trạng thái.
- Quản lý kho, người phụ trách và lịch sử nhập/xuất/giữ/trả SIM.
- Quản lý đơn hàng, thanh toán và vòng đời xử lý; hủy đơn tự động trả SIM về kho.
- Quản lý khách hàng, nhân sự, trạng thái và gán nhiều vai trò.
- Ma trận vai trò/quyền; menu và route chỉ hiển thị/cho phép module được cấp quyền.
- Quản lý tin tức, SEO bài viết và trạng thái xuất bản.
- Quản lý chương trình khuyến mại, thời gian, đối tượng, coupon và hạng hội viên áp dụng.
- CMS “Bố cục bán hàng”: thêm/sửa/xóa/sắp xếp section bằng trường dữ liệu an toàn.
- Quản lý hạng hội viên, hệ số tích điểm, giảm giá, miễn vận chuyển và điều chỉnh điểm.
- Hộp thư CSKH: phân công nhân viên, ưu tiên, trạng thái, phản hồi và ghi chú nội bộ.
- Cấu hình branding, thương mại, loyalty, thông báo, SEO/analytics, tích hợp, mạng xã hội và bảo mật.
- Nhật ký thao tác cho các thay đổi quan trọng.

## 4. RBAC đa vai trò

Hệ thống có **28 quyền** thuộc 14 nhóm module. Một tài khoản có thể mang nhiều vai trò; quyền hiệu lực là hợp của các vai trò đang hoạt động. Menu admin được sinh động theo quyền, còn middleware kiểm tra quyền ở máy chủ nên không thể truy cập trái phép bằng URL trực tiếp.

| Vai trò mẫu | Phạm vi chính |
|---|---|
| Quản trị tối cao | Toàn quyền hệ thống |
| Quản trị hệ thống | Người dùng, vai trò, cấu hình, nhật ký |
| Quản lý kinh doanh | Đơn hàng, SIM, kho, khách hàng, khuyến mại, hội viên, báo cáo |
| Quản lý bán hàng | Đơn hàng, SIM, nhân viên bán hàng, CSKH, hội viên |
| Nhân viên bán hàng | Xem/cập nhật đơn, xem SIM, phản hồi khách hàng |
| Quản lý kho | SIM, kho, xem đơn cần xuất |
| Nhân viên kho | Xem/cập nhật SIM, xem kho và đơn |
| Marketing | Tin tức, khuyến mại, CMS, xem sản phẩm |
| Chăm sóc khách hàng | Khách hàng, đơn, hội thoại hỗ trợ, hội viên |
| Kế toán | Đơn hàng, thanh toán và báo cáo |
| Khách hàng | Website mua hàng và khu vực tài khoản |

Admin có thể tạo thêm vai trò và chọn từng quyền mà không cần sửa mã nguồn.

## 5. Hội viên và đặc quyền

| Hạng | Điều kiện mẫu | Đặc quyền |
|---|---:|---|
| Thành viên | Mặc định | Tích 1 điểm/10.000₫, theo dõi đơn |
| Bạc | 5 triệu, 2 đơn | Điểm x1,2, ưu đãi sinh nhật, hỗ trợ ưu tiên |
| Vàng | 15 triệu, 5 đơn | Điểm x1,5, giảm thêm 5%, miễn vận chuyển |
| VIP Kim cương | 40 triệu, 10 đơn | Điểm x2, giảm thêm 8%, giữ số ưu tiên, CSKH riêng |

Điểm và doanh số chỉ ghi nhận khi đơn đã thanh toán/hoàn tất. Giao dịch loyalty chống cộng điểm trùng cho cùng một đơn.

## 6. Cài đặt nhanh bằng SQLite

### Yêu cầu

- PHP 8.3 trở lên và các extension Laravel thông dụng.
- Composer 2.
- Node.js 20 trở lên và npm.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

Mở `http://127.0.0.1:8000`.

## 7. Chạy bằng XAMPP/MySQL

Có thể quản lý cơ sở dữ liệu hoàn toàn bằng **XAMPP/phpMyAdmin**.

1. Cài XAMPP và bật Apache + MySQL.
2. Truy cập phpMyAdmin, tạo database `viettel_sim_store`, collation `utf8mb4_unicode_ci`.
3. Sao chép `.env.example` thành `.env`, sau đó cấu hình:

```dotenv
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=viettel_sim_store
DB_USERNAME=root
DB_PASSWORD=
```

4. Chạy:

```bash
composer install
php artisan key:generate
php artisan config:clear
php artisan migrate:fresh --seed
npm install
npm run build
php artisan serve
```

> XAMPP phải dùng PHP **8.3+**. Nếu XAMPP dùng PHP cũ hơn, hãy nâng cấp XAMPP hoặc chạy Artisan bằng PHP 8.3+ bên ngoài; MySQL/phpMyAdmin của XAMPP vẫn sử dụng bình thường.

## 8. Tài khoản và dữ liệu mẫu

| Tài khoản | Email | Mật khẩu |
|---|---|---|
| Quản trị tối cao | `admin@viettel-sim.vn` | `Admin@123` |
| Quản lý kinh doanh | `manager@viettel-sim.vn` | `Manager@123` |
| Nhân viên bán hàng | `sales@viettel-sim.vn` | `Staff@123` |
| Nhân viên kho | `warehouse@viettel-sim.vn` | `Staff@123` |
| Marketing | `marketing@viettel-sim.vn` | `Staff@123` |
| Chăm sóc khách hàng | `support@viettel-sim.vn` | `Staff@123` |
| Khách hàng mẫu | `customer@viettel-sim.vn` | `Customer@123` |

Seeder tạo 18 người dùng, 11 vai trò, 28 quyền, 30 SIM, 5 danh mục, 3 kho, đơn hàng, thanh toán, coupon, 4 bài viết, 3 khuyến mại, 4 hạng hội viên, CMS, hội thoại CSKH và cấu hình mẫu.

Mã giảm giá mẫu: `VIETTEL100`, `SO10`.

## 9. Thanh toán VNPAY/MoMo

Mặc định `.env`:

```dotenv
PAYMENT_DEMO_MODE=true
```

Chế độ demo vẫn chạy đủ quy trình: tạo payment, xác nhận, cập nhật đơn, xuất kho, thông báo và tích điểm.

Khi dùng sandbox/production thật:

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

`APP_URL` phải là HTTPS công khai để cổng thanh toán gọi return URL/IPN. Khóa bí mật chỉ đặt trong `.env`, không lưu database hoặc commit Git.

## 10. REST API v1

- `GET /api/v1/categories`
- `GET /api/v1/sims`
- `GET /api/v1/sims/{phone_number}`
- `POST /api/v1/orders`

```http
GET /api/v1/sims?search=6868&prefix=098&type=prepaid&min_price=500000&max_price=5000000
Accept: application/json
```

Chi tiết: [`docs/API.md`](docs/API.md).

## 11. Kiểm thử và chất lượng

```bash
vendor/bin/pint --test
php artisan test --compact
composer audit --no-interaction
npm audit
npm run build
```

Bộ test hiện có **28 test / 99 assertions**, bao phủ catalog, checkout, API, RBAC, CMS, thông báo, loyalty, CSKH, VNPAY/MoMo và nghiệp vụ trả SIM về kho.

## 12. Cấu trúc thư mục

```text
app/
├── Actions/                         # Tạo đơn, hoàn tất thanh toán, đổi trạng thái
├── Enums/                           # Trạng thái và kiểu nghiệp vụ
├── Http/
│   ├── Controllers/Admin/           # Trung tâm quản trị
│   ├── Controllers/Api/V1/          # REST API
│   ├── Middleware/                  # RBAC và bảo vệ route
│   ├── Requests/                    # Validation
│   └── Resources/                   # JSON Resource
├── Models/                          # Eloquent model và quan hệ
├── Notifications/                   # Thông báo đơn hàng/CSKH
└── Services/                        # Cart, loyalty, permission, payment
database/
├── factories/
├── migrations/
└── seeders/
resources/views/
├── account/                         # Tài khoản, hội viên, thông báo, hỗ trợ
├── admin/                           # Các module quản trị
├── catalog/ checkout/ cart/         # Luồng mua hàng
├── news/ promotions/ support/       # Nội dung và CSKH
└── layouts/                         # Layout user/admin
routes/
├── web.php
└── api.php
tests/Feature/                       # Kiểm thử nghiệp vụ và phân quyền
```

Tài liệu phân tích, use case, kiến trúc, ERD và quy tắc nghiệp vụ: [`docs/PHAN_TICH_THIET_KE.md`](docs/PHAN_TICH_THIET_KE.md).
