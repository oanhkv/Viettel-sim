# Viettel SIM Store

Website thương mại điện tử kinh doanh SIM số Viettel được xây dựng bằng **PHP 8.3+ / Laravel 13**, theo kiến trúc **MVC**, có website khách hàng, trung tâm quản trị, REST API, RBAC đa vai trò, quản lý kho, CMS, hội viên, thông báo, CSKH trực tuyến và thanh toán VNPAY/MoMo.

> Đây là dự án đồ án và hệ thống demo. Thương hiệu, số điện thoại, dữ liệu khách hàng, nội dung khuyến mại và thông tin liên hệ trong dữ liệu mẫu chỉ dùng để minh họa.

## 1. Công nghệ sử dụng

| Thành phần | Công nghệ |
|---|---|
| Backend | PHP 8.3+, Laravel 13.48, Eloquent ORM |
| Kiến trúc | MVC + Action + Service + Form Request + Repository-style query scopes |
| Frontend | Blade, Tailwind CSS 4, JavaScript, Vite, responsive UI, dark/light mode |
| Cơ sở dữ liệu | MySQL 8.x hoặc MariaDB 10.6+; tương thích XAMPP/phpMyAdmin; hỗ trợ SQLite |
| API | REST API v1, JSON Resource, validation và rate limiting |
| Phân quyền | RBAC nhiều-nhiều: User ↔ Role ↔ Permission |
| Thanh toán | COD khi giao tận nơi, thanh toán tại cửa hàng, VNPAY HMAC-SHA512, MoMo HMAC-SHA256, chế độ demo |
| Thông báo | Database Notification, trung tâm thông báo khách hàng và quản trị |
| Kiểm thử | PHPUnit Feature/Unit tests |
| Bảo mật | CSRF, hash mật khẩu, validation, transaction, row lock, signed URL, middleware RBAC |

Dự án tuân thủ MVC của Laravel:

- **Model:** `app/Models` chứa mô hình dữ liệu và quan hệ Eloquent.
- **View:** `resources/views` chứa giao diện Blade cho website và quản trị.
- **Controller:** `app/Http/Controllers` tiếp nhận request và điều phối nghiệp vụ.
- Nghiệp vụ phức tạp được tách vào `app/Actions` và `app/Services` để controller gọn, dễ kiểm thử.

## 2. Chức năng chính

### Website khách hàng

- Trang chủ thương mại điện tử với banner động, bộ sưu tập SIM, quảng cáo, tin tức và khuyến mại.
- Tìm kiếm/lọc SIM theo đầu số, dạng số, danh mục, giá, từ khóa và phân loại rõ SIM vật lý/eSIM.
- Chi tiết SIM có chính sách gói cước dài, data, thoại, SMS, tiện ích, ứng dụng ưu đãi, cam kết, hướng dẫn và đặc quyền.
- Giỏ hàng và checkout hiện đại, tự điền hồ sơ/địa chỉ mặc định, chỉ mở biểu mẫu khi khách muốn thay đổi.
- Tách riêng quy trình SIM vật lý và eSIM: giao tận nơi, nhận tại cửa hàng gần địa chỉ, thiết bị tương thích, email nhận QR, xác minh và kích hoạt.
- Thanh toán theo cách nhận SIM: COD khi giao tận nơi; thanh toán tại quầy hoặc trả trước VNPAY/MoMo khi nhận tại cửa hàng; eSIM chỉ thanh toán trực tuyến.
- Đăng ký, đăng nhập, hồ sơ, ảnh đại diện, đổi mật khẩu, sổ địa chỉ, lịch sử đơn hàng và lịch sử đăng nhập theo thiết bị/IP.
- Quên mật khẩu qua liên kết email dùng một lần; có luồng chat/phiếu hỗ trợ khi khách không còn truy cập email.
- Hội viên, điểm thưởng, quyền lợi theo hạng và lịch sử tích/điều chỉnh điểm.
- Trung tâm thông báo đã đọc/chưa đọc, điều hướng đúng nội dung liên quan.
- Tin tức, khuyến mại và cửa sổ chat trực tiếp là kênh hỗ trợ chính trên trang bán hàng.
- Giao diện responsive, dark/light mode và validation tiếng Việt.

### Trung tâm quản trị

- Dashboard doanh thu, đơn hàng, tồn kho, biểu đồ và báo cáo theo thời gian.
- Quản lý SIM, giá, gói cước chuẩn hóa, trạng thái, kho và lịch sử giao dịch kho.
- Quản lý đơn hàng, thanh toán, quy trình xử lý và trả SIM về kho khi hủy.
- Quản lý khách hàng, nhân sự, nhiều vai trò và ma trận quyền.
- Quản lý kho, điểm nhận SIM, tọa độ/giờ phục vụ, tin tức, khuyến mại, coupon, hội viên và điểm thưởng.
- CMS bố cục trang bán hàng, nội dung section, hình ảnh và thứ tự hiển thị.
- Hộp thư CSKH, phân công nhân viên, trả lời chat và ghi chú nội bộ.
- Hỗ trợ quản trị viên tạo/gửi liên kết khôi phục sau khi xác minh khách hàng; không xem hoặc gửi lại mật khẩu cũ.
- Cấu hình hệ thống, thương hiệu, SEO, tích hợp, mạng xã hội và bảo mật.
- Xuất báo cáo kinh doanh và lưu nhật ký thao tác quan trọng.

## 3. Yêu cầu môi trường

Cài các thành phần sau trước khi chạy:

- **PHP 8.3 trở lên**.
- **Composer 2.x**.
- **Node.js 20 trở lên** và npm.
- **MySQL 8.x hoặc MariaDB 10.6+**.
- Git.

Các PHP extension cần bật:

```text
bcmath, ctype, curl, dom, fileinfo, filter, hash, mbstring,
openssl, PDO, pdo_mysql, session, tokenizer, xml
```

Nếu dùng SQLite, bật thêm `pdo_sqlite`.

## 4. Cài nhanh bằng Windows + XAMPP

### Bước 1: tải mã nguồn

Mở PowerShell hoặc Command Prompt:

```bat
cd C:\xampp\htdocs
git clone https://github.com/oanhkv/Viettel-sim.git viettel-sim
cd viettel-sim
```

Có thể đặt project ở thư mục khác; không bắt buộc phải nằm trong `htdocs` nếu chạy bằng `php artisan serve`.

### Bước 2: bật cơ sở dữ liệu

1. Mở **XAMPP Control Panel**.
2. Bật **MySQL**. Apache không bắt buộc nếu dùng Laravel development server.
3. Mở `http://localhost/phpmyadmin`.
4. Tạo database rỗng tên `sim_viettel`, collation `utf8mb4_unicode_ci`.

### Bước 3: cấu hình môi trường

```bat
copy .env.example .env
```

Mặc định `.env.example` đã phù hợp với XAMPP thông dụng:

```dotenv
APP_URL=http://127.0.0.1:8001
APP_TIMEZONE=Asia/Ho_Chi_Minh

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_viettel
DB_USERNAME=root
DB_PASSWORD=
```

Nếu MySQL của bạn có mật khẩu hoặc chạy cổng khác, sửa lại `.env` trước khi cài.

### Bước 4: chạy bộ cài tự động

```bat
scripts\setup-xampp-windows.bat
```

Bộ cài sẽ tự động:

1. Kiểm tra PHP, Composer, Node.js và npm.
2. Cài thư viện PHP bằng Composer.
3. Cài thư viện frontend bằng npm.
4. Tạo `APP_KEY`.
5. Tạo liên kết `public/storage`.
6. Chạy migrations và seed dữ liệu mẫu.
7. Build CSS/JavaScript production.

### Bước 5: chạy website

Nếu XAMPP PHP nằm tại `C:\xampp\php`:

```bat
C:\xampp\php\php.exe artisan serve --host=127.0.0.1 --port=8001
```

Hoặc khi PHP đã có trong PATH:

```bat
php artisan serve --host=127.0.0.1 --port=8001
```

Mở:

- Website bán hàng: `http://127.0.0.1:8001`
- Trang quản trị: `http://127.0.0.1:8001/admin`
- phpMyAdmin: `http://localhost/phpmyadmin`

> Nếu chạy bằng Apache thay vì `artisan serve`, DocumentRoot/VirtualHost phải trỏ tới thư mục `public`, không trỏ trực tiếp vào thư mục gốc của project.

## 5. Cài nhanh trên Linux/macOS

Bật MySQL/MariaDB, tạo database `sim_viettel`, sau đó:

```bash
git clone https://github.com/oanhkv/Viettel-sim.git viettel-sim
cd viettel-sim
cp .env.example .env
bash scripts/setup-linux-macos.sh
php artisan serve --host=127.0.0.1 --port=8001
```

Cấp quyền chạy trực tiếp nếu cần:

```bash
chmod +x scripts/setup-linux-macos.sh
./scripts/setup-linux-macos.sh
```

## 6. Hai cách khởi tạo cơ sở dữ liệu

### Cách A — Migration + Seeder, khuyến nghị cho lập trình

Tạo database rỗng `sim_viettel`, cấu hình `.env`, rồi chạy:

```bash
php artisan migrate --seed
```

Muốn xóa toàn bộ dữ liệu và tạo lại từ đầu:

```bash
php artisan migrate:fresh --seed
```

> `migrate:fresh` xóa toàn bộ bảng hiện tại. Không dùng trên database đang có dữ liệu cần giữ.

### Cách B — Nhập file SQL bằng phpMyAdmin

File đã đóng gói:

```text
database/sql/sim_viettel.sql
```

File gồm 35 bảng, khóa chính, khóa ngoại, chỉ mục và dữ liệu demo hoàn chỉnh.

1. Mở phpMyAdmin.
2. Chọn **Import/Nhập**.
3. Chọn `database/sql/sim_viettel.sql`.
4. Thực hiện import.
5. Cài thư viện nhưng bỏ qua migration/seeder:

```bat
scripts\setup-xampp-windows.bat --skip-db
```

Hoặc trên Linux/macOS:

```bash
bash scripts/setup-linux-macos.sh --skip-db
```

Chi tiết thêm: [`database/sql/README.md`](database/sql/README.md).

## 7. Cài thủ công

Nếu không dùng script tự động:

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan config:clear
php artisan storage:link
php artisan migrate --seed
npm ci
npm run build
php artisan serve --host=127.0.0.1 --port=8001
```

Trên Windows thay `cp` bằng:

```bat
copy .env.example .env
```

Khi phát triển frontend và muốn tự động cập nhật giao diện:

```bash
npm run dev
```

Mở một terminal khác để chạy Laravel:

```bash
php artisan serve --host=127.0.0.1 --port=8001
```

## 8. Chạy bằng SQLite

Sửa `.env`:

```dotenv
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

Tạo file database và chạy migration:

```bash
touch database/database.sqlite
php artisan migrate:fresh --seed
```

Windows PowerShell:

```powershell
New-Item database/database.sqlite -ItemType File -Force
php artisan migrate:fresh --seed
```

## 9. Chạy MySQL bằng Docker

`compose.yaml` chỉ khởi tạo MySQL và Adminer; PHP/Laravel vẫn chạy trên máy:

```bash
docker compose up -d
```

Cấu hình `.env` khi dùng Docker Compose:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=sim_viettel
DB_USERNAME=viettel
DB_PASSWORD=secret
```

Adminer: `http://127.0.0.1:8080`.

## 10. Tài khoản và dữ liệu mẫu

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Quản trị tối cao | `admin@viettel-sim.vn` | `Admin@123` |
| Quản lý kinh doanh | `manager@viettel-sim.vn` | `Manager@123` |
| Nhân viên bán hàng | `sales@viettel-sim.vn` | `Staff@123` |
| Nhân viên kho | `warehouse@viettel-sim.vn` | `Staff@123` |
| Marketing | `marketing@viettel-sim.vn` | `Staff@123` |
| Chăm sóc khách hàng | `support@viettel-sim.vn` | `Staff@123` |
| Khách hàng mẫu | `customer@viettel-sim.vn` | `Customer@123` |

Dữ liệu mẫu chính:

- 18 người dùng.
- 11 vai trò và 28 quyền.
- 5 danh mục, 3 kho và 30 SIM.
- 14 đơn hàng mẫu.
- 6 bài viết và 6 chương trình khuyến mại.
- 4 hạng hội viên.
- Dữ liệu CMS, coupon, thanh toán, thông báo và hội thoại CSKH.

Mã giảm giá mẫu: `VIETTEL100`, `SO10`.

> Các mật khẩu trên chỉ dành cho môi trường demo. Phải đổi hoặc xóa tài khoản mẫu trước khi triển khai thật.

### Cấu hình email cho chức năng quên mật khẩu

Mặc định dự án dùng `MAIL_MAILER=log`, vì vậy email thật chưa được gửi. Trong môi trường này, quản trị viên có quyền `users.update` có thể xác minh khách hàng rồi tạo liên kết khôi phục dùng một lần tại **Quản trị → Người dùng** hoặc ngay trong hội thoại hỗ trợ.

Để tự động gửi liên kết qua Gmail SMTP, cấu hình `.env`:

```dotenv
MAIL_MAILER=smtp
MAIL_SCHEME=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD="google-app-password"
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Sau đó xóa cache cấu hình:

```bash
php artisan optimize:clear
```

Gmail yêu cầu bật xác minh hai bước và tạo **Mật khẩu ứng dụng**; không dùng mật khẩu đăng nhập Gmail thông thường. Không commit thông tin SMTP thật lên Git.

Quy trình bảo mật:

1. Khách nhập email tại `/quen-mat-khau`.
2. Liên kết đặt lại có thời hạn 60 phút và chỉ dùng được một lần.
3. Nếu khách mất quyền truy cập email, nhân viên xác minh qua chat/điện thoại rồi gửi liên kết một lần trực tiếp vào cửa sổ chat.
4. Khách chưa đăng nhập vẫn đọc được phản hồi trên cùng trình duyệt đã gửi yêu cầu; hệ thống hiển thị số tin chưa đọc và nút mở liên kết khôi phục.
5. Hệ thống ghi nhật ký người tạo liên kết nhưng không ghi token hoặc URL bí mật.
6. Sau khi đổi mật khẩu thành công, các phiên đăng nhập cũ bị đăng xuất.

## 11. Thanh toán VNPAY/MoMo

Mặc định hệ thống dùng chế độ demo:

```dotenv
PAYMENT_DEMO_MODE=true
```

Chế độ này vẫn thực hiện luồng tạo giao dịch, cập nhật đơn, xuất kho, gửi thông báo và tích điểm nhưng không gọi cổng thanh toán thật.

Khi dùng sandbox/production:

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

Không commit khóa bí mật lên Git. `APP_URL` cần là URL HTTPS công khai nếu cổng thanh toán phải gọi return URL/IPN từ Internet.

## 12. REST API v1

Các endpoint chính:

- `GET /api/v1/categories`
- `GET /api/v1/sims`
- `GET /api/v1/sims/{phone_number}`
- `POST /api/v1/orders`

Ví dụ:

```http
GET /api/v1/sims?search=6868&prefix=098&type=prepaid&min_price=500000&max_price=5000000
Accept: application/json
```

Tài liệu API: [`docs/API.md`](docs/API.md).

## 13. Kiểm thử và kiểm tra chất lượng

```bash
vendor/bin/pint --test
php artisan test --compact
npm run build
composer audit --no-interaction
npm audit
```

Trạng thái hiện tại: **39 tests / 155 assertions** đã chạy thành công.

Các nhóm test bao phủ catalog, checkout, API, RBAC, báo cáo, CMS, thông báo, validation tiếng Việt, loyalty, chat/CSKH và VNPAY/MoMo.

## 14. Lệnh thường dùng

```bash
# Xóa cache cấu hình/view/route
php artisan optimize:clear

# Tạo lại dữ liệu demo
php artisan migrate:fresh --seed

# Xem danh sách route
php artisan route:list

# Chạy queue worker nếu chuyển QUEUE_CONNECTION khỏi sync/database demo
php artisan queue:work

# Build giao diện production
npm run build
```

## 15. Xử lý lỗi thường gặp

### `could not find driver`

Bật `pdo_mysql` trong `php.ini`, sau đó khởi động lại terminal/Apache. Với XAMPP, kiểm tra file `C:\xampp\php\php.ini`.

### `Access denied for user` hoặc `Connection refused`

- Bật MySQL trong XAMPP.
- Kiểm tra `DB_HOST`, `DB_PORT`, `DB_USERNAME`, `DB_PASSWORD` trong `.env`.
- Chạy `php artisan config:clear` sau khi sửa `.env`.

### `Unknown database 'sim_viettel'`

Tạo database `sim_viettel` trong phpMyAdmin trước khi chạy migration, hoặc import file SQL đã đóng gói.

### Trang không có CSS/JavaScript

```bash
npm ci
npm run build
php artisan optimize:clear
```

### Không hiển thị ảnh upload

```bash
php artisan storage:link
```

Trên Windows, chạy Terminal bằng quyền phù hợp nếu hệ điều hành không cho tạo symbolic link.

### Cổng `8001` đang được sử dụng

Dùng cổng khác và cập nhật `APP_URL`:

```bash
php artisan serve --port=8002
```

### Lỗi 419/CSRF sau khi đổi URL

Xóa cookie localhost, kiểm tra `APP_URL`, sau đó:

```bash
php artisan optimize:clear
```

## 16. Cấu trúc thư mục

```text
app/
├── Actions/                         # Tạo đơn, thanh toán, đổi trạng thái
├── Enums/                           # Enum trạng thái và kiểu nghiệp vụ
├── Http/
│   ├── Controllers/Admin/           # Trung tâm quản trị
│   ├── Controllers/Api/V1/          # REST API
│   ├── Middleware/                  # RBAC và bảo vệ route
│   ├── Requests/                    # Validation
│   └── Resources/                   # JSON Resource
├── Models/                          # Eloquent model và quan hệ
├── Notifications/                   # Thông báo đơn hàng/CSKH
└── Services/                        # Cart, loyalty, permission, report, payment
database/
├── factories/
├── migrations/
├── seeders/
└── sql/sim_viettel.sql              # Gói database MySQL/MariaDB
docs/
├── uml/                             # Mã PlantUML và SVG đã sinh
└── database-specification.md        # Từ điển dữ liệu đầy đủ
resources/views/
├── account/                         # Tài khoản, hội viên, thông báo, hỗ trợ
├── admin/                           # Các module quản trị
├── catalog/ checkout/ cart/         # Luồng mua hàng
├── news/ promotions/ support/       # Nội dung và CSKH
└── layouts/                         # Layout khách hàng/admin
scripts/
├── setup-linux-macos.sh
└── setup-xampp-windows.bat
routes/
├── web.php
└── api.php
tests/Feature/                       # Kiểm thử nghiệp vụ và phân quyền
```

## 17. Tài liệu dự án

- Phân tích, use case, kiến trúc và ERD: [`docs/PHAN_TICH_THIET_KE.md`](docs/PHAN_TICH_THIET_KE.md)
- Bộ mã PlantUML MVC, Use Case, BFD và ERD: [`docs/uml/README.md`](docs/uml/README.md)
- Đặc tả chi tiết toàn bộ bảng và quan hệ CSDL: [`docs/database-specification.md`](docs/database-specification.md)
- Tài liệu REST API: [`docs/API.md`](docs/API.md)
- Hướng dẫn file SQL: [`database/sql/README.md`](database/sql/README.md)

## 18. Quy trình cập nhật mã nguồn

```bash
git pull origin main
composer install
npm ci
php artisan migrate --force
php artisan optimize:clear
npm run build
```

Không chạy `migrate:fresh` khi muốn giữ dữ liệu hiện có.
