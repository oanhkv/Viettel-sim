# ĐẶC TẢ CƠ SỞ DỮ LIỆU – VIETTEL SIM STORE

## 1. Thông tin chung

- Hệ quản trị: **MySQL/MariaDB**.
- Tên cơ sở dữ liệu dùng trong dự án: **`sim_viettel`**.
- ORM: **Laravel Eloquent**.
- Chuẩn khóa chính: `BIGINT UNSIGNED AUTO_INCREMENT`, trừ các bảng dùng UUID hoặc khóa ghép.
- Tiền tệ được lưu bằng số nguyên VND để tránh sai số số thực.
- Các cột JSON được Laravel cast thành mảng.

### Quy ước

| Ký hiệu | Ý nghĩa |
|---|---|
| PK | Khóa chính |
| FK | Khóa ngoại |
| UK | Duy nhất |
| IDX | Chỉ mục |
| NN | Không được để trống |
| NULL | Cho phép để trống |

## 2. Nhóm tài khoản và phân quyền

### 2.1. Bảng `users`

Lưu khách hàng, nhân viên và tài khoản quản trị.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh người dùng |
| `code` | VARCHAR(20) | Có | UK | Mã khách hàng hoặc nhân viên |
| `name` | VARCHAR(255) | Không |  | Họ và tên |
| `email` | VARCHAR(255) | Không | UK | Email đăng nhập |
| `email_verified_at` | TIMESTAMP | Có |  | Thời điểm xác minh email |
| `phone` | VARCHAR(15) | Có | UK | Số điện thoại |
| `avatar` | VARCHAR(255) | Có |  | Đường dẫn ảnh đại diện |
| `date_of_birth` | DATE | Có |  | Ngày sinh |
| `password` | VARCHAR(255) | Không |  | Mật khẩu đã băm |
| `role` | VARCHAR(20) | Không | `customer`, IDX cùng `status` | Vai trò cơ bản: admin, manager, sales, warehouse, customer |
| `status` | VARCHAR(20) | Không | `active` | active, inactive hoặc locked |
| `department` | VARCHAR(255) | Có |  | Phòng ban |
| `position` | VARCHAR(255) | Có |  | Chức vụ |
| `hired_at` | DATE | Có |  | Ngày tuyển dụng |
| `last_login_at` | TIMESTAMP | Có |  | Lần đăng nhập gần nhất |
| `remember_token` | VARCHAR(100) | Có |  | Token ghi nhớ đăng nhập |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 2.2. Bảng `roles`

Lưu các vai trò RBAC có thể cấu hình.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh vai trò |
| `name` | VARCHAR(255) | Không |  | Tên hiển thị |
| `slug` | VARCHAR(50) | Không | UK | Mã vai trò |
| `description` | TEXT | Có |  | Mô tả phạm vi |
| `is_system` | BOOLEAN | Không | `false` | Vai trò hệ thống |
| `is_active` | BOOLEAN | Không | `true` | Trạng thái sử dụng |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 2.3. Bảng `role_user`

Bảng trung gian quan hệ nhiều-nhiều giữa người dùng và vai trò.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `role_id` | BIGINT UNSIGNED | Không | PK ghép, FK → `roles.id`, CASCADE | Vai trò được gán |
| `user_id` | BIGINT UNSIGNED | Không | PK ghép, FK → `users.id`, CASCADE | Người được gán |
| `assigned_by` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Người thực hiện gán |
| `created_at` | TIMESTAMP | Có |  | Ngày gán |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 2.4. Bảng `permissions`

Lưu quyền thao tác theo module.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh quyền |
| `name` | VARCHAR(255) | Không |  | Tên quyền |
| `slug` | VARCHAR(100) | Không | UK | Mã quyền, ví dụ `sims.update` |
| `module` | VARCHAR(50) | Không | IDX | Module chức năng |
| `description` | TEXT | Có |  | Mô tả |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 2.5. Bảng `permission_role`

Bảng trung gian quan hệ nhiều-nhiều giữa vai trò và quyền.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `permission_id` | BIGINT UNSIGNED | Không | PK ghép, FK → `permissions.id`, CASCADE | Quyền |
| `role_id` | BIGINT UNSIGNED | Không | PK ghép, FK → `roles.id`, CASCADE | Vai trò |

### 2.6. Bảng `addresses`

Lưu sổ địa chỉ nhận hàng của khách hàng.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh địa chỉ |
| `user_id` | BIGINT UNSIGNED | Không | FK → `users.id`, CASCADE | Chủ sở hữu |
| `recipient_name` | VARCHAR(255) | Không |  | Người nhận |
| `phone` | VARCHAR(15) | Không |  | Số điện thoại nhận hàng |
| `province` | VARCHAR(255) | Không |  | Tỉnh/thành phố |
| `district` | VARCHAR(255) | Không |  | Quận/huyện |
| `ward` | VARCHAR(255) | Không |  | Phường/xã |
| `address_line` | VARCHAR(255) | Không |  | Địa chỉ chi tiết |
| `is_default` | BOOLEAN | Không | `false`, IDX cùng `user_id` | Địa chỉ mặc định |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 2.7. Bảng `notification_preferences`

Lưu lựa chọn kênh nhận thông báo của từng người dùng.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh cấu hình |
| `user_id` | BIGINT UNSIGNED | Không | UK, FK → `users.id`, CASCADE | Mỗi người dùng có tối đa một cấu hình |
| `in_app` | BOOLEAN | Không | `true` | Nhận thông báo trong ứng dụng |
| `email` | BOOLEAN | Không | `true` | Nhận qua email |
| `sms` | BOOLEAN | Không | `false` | Nhận qua SMS |
| `zalo` | BOOLEAN | Không | `false` | Nhận qua Zalo |
| `categories` | JSON | Có |  | Nhóm thông báo được nhận |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 2.8. Bảng `notifications`

Bảng thông báo polymorphic chuẩn Laravel.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | CHAR(36) | Không | PK | UUID thông báo |
| `type` | VARCHAR(255) | Không |  | Lớp thông báo |
| `notifiable_type` | VARCHAR(255) | Không | IDX ghép | Kiểu đối tượng nhận |
| `notifiable_id` | BIGINT UNSIGNED | Không | IDX ghép | ID đối tượng nhận |
| `data` | TEXT | Không |  | Nội dung JSON đã tuần tự hóa |
| `read_at` | TIMESTAMP | Có |  | Thời điểm đã đọc |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 2.9. Bảng `audit_logs`

Theo dõi thao tác thay đổi dữ liệu quan trọng.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh nhật ký |
| `user_id` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Người thực hiện |
| `action` | VARCHAR(50) | Không |  | Hành động create/update/delete/... |
| `auditable_type` | VARCHAR(255) | Không | IDX ghép | Loại đối tượng bị tác động |
| `auditable_id` | BIGINT UNSIGNED | Có | IDX ghép | ID đối tượng |
| `old_values` | JSON | Có |  | Dữ liệu trước thay đổi |
| `new_values` | JSON | Có |  | Dữ liệu sau thay đổi |
| `ip_address` | VARCHAR(45) | Có |  | IPv4/IPv6 |
| `user_agent` | TEXT | Có |  | Trình duyệt/thiết bị |
| `created_at` | TIMESTAMP | Không | CURRENT_TIMESTAMP | Thời điểm phát sinh |

### 2.10. Bảng `login_histories`

Lưu lịch sử đăng nhập phục vụ người dùng tự kiểm tra bảo mật tài khoản.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh lịch sử |
| `user_id` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Tài khoản liên quan |
| `email` | VARCHAR(255) | Không | IDX cùng `logged_in_at` | Email đã dùng đăng nhập |
| `status` | VARCHAR(20) | Không | IDX cùng `logged_in_at` | success, failed hoặc blocked |
| `ip_address` | VARCHAR(45) | Có |  | IPv4/IPv6 |
| `user_agent` | TEXT | Có |  | Chuỗi nhận diện trình duyệt gốc |
| `device` | VARCHAR(60) | Có |  | Máy tính, điện thoại hoặc máy tính bảng |
| `browser` | VARCHAR(80) | Có |  | Tên trình duyệt đã phân tích |
| `platform` | VARCHAR(80) | Có |  | Hệ điều hành |
| `logged_in_at` | TIMESTAMP | Không | IDX cùng `user_id` | Thời điểm thử đăng nhập |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

## 3. Nhóm sản phẩm và kho

### 3.1. Bảng `categories`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh danh mục |
| `name` | VARCHAR(255) | Không |  | Tên danh mục |
| `slug` | VARCHAR(255) | Không | UK | Đường dẫn thân thiện |
| `description` | TEXT | Có |  | Mô tả |
| `icon` | VARCHAR(255) | Có |  | Tên icon |
| `is_active` | BOOLEAN | Không | `true` | Trạng thái |
| `sort_order` | SMALLINT UNSIGNED | Không | `0` | Thứ tự hiển thị |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

Chỉ mục: `INDEX(is_active, sort_order)`.

### 3.2. Bảng `warehouses`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh kho |
| `code` | VARCHAR(20) | Không | UK | Mã kho |
| `name` | VARCHAR(255) | Không |  | Tên kho |
| `phone` | VARCHAR(15) | Có |  | Điện thoại |
| `address` | VARCHAR(255) | Không |  | Địa chỉ |
| `province` | VARCHAR(100) | Có |  | Tỉnh/thành phục vụ |
| `district` | VARCHAR(100) | Có |  | Quận/huyện phục vụ |
| `latitude` | DECIMAL(10,7) | Có |  | Vĩ độ dùng gợi ý cửa hàng gần nhất |
| `longitude` | DECIMAL(10,7) | Có |  | Kinh độ dùng gợi ý cửa hàng gần nhất |
| `opening_hours` | VARCHAR(100) | Có |  | Giờ phục vụ |
| `is_pickup_point` | BOOLEAN | Không | `true` | Cho phép khách đến nhận SIM |
| `manager_id` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Người quản lý |
| `is_active` | BOOLEAN | Không | `true` | Trạng thái hoạt động |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 3.3. Bảng `service_packages`

Chuẩn hóa nội dung gói cước để nhiều SIM có thể dùng chung một cấu hình quyền lợi nhưng đơn hàng vẫn lưu snapshot lịch sử.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh gói |
| `code` | VARCHAR(30) | Không | UK | Mã gói, ví dụ N400, V120B |
| `name` | VARCHAR(255) | Không |  | Tên hiển thị |
| `eligible_sim_type` | VARCHAR(20) | Có | IDX cùng `is_active` | Loại SIM ưu tiên áp dụng |
| `price` | BIGINT UNSIGNED | Không |  | Giá mỗi chu kỳ |
| `billing_cycle` | VARCHAR(30) | Không | `month` | Mã chu kỳ |
| `cycle_label` | VARCHAR(50) | Không | `Tháng` | Nhãn chu kỳ |
| `data_benefit` | VARCHAR(255) | Có |  | Quyền lợi data |
| `onnet_benefit` | VARCHAR(255) | Có |  | Quyền lợi thoại nội mạng |
| `offnet_benefit` | VARCHAR(255) | Có |  | Quyền lợi thoại ngoại mạng |
| `sms_benefit` | VARCHAR(255) | Có |  | Quyền lợi SMS |
| `utilities` | JSON | Có |  | TV360, MCA và tiện ích khác |
| `free_data_apps` | JSON | Có |  | Ứng dụng được ưu đãi data |
| `promotion_duration_months` | SMALLINT UNSIGNED | Không | `0` | Thời gian hưởng ưu đãi |
| `minimum_commitment_fee` | BIGINT UNSIGNED | Không | `0` | Cước cam kết tối thiểu |
| `commitment_months` | SMALLINT UNSIGNED | Không | `0` | Số tháng cam kết |
| `policy_items` | JSON | Có |  | Các điều khoản gói |
| `usage_instructions` | JSON | Có |  | Hướng dẫn sử dụng |
| `priority_privileges` | JSON | Có |  | Đặc quyền ưu tiên |
| `renewal_instruction` | TEXT | Có |  | Quy tắc gia hạn |
| `balance_check_instruction` | TEXT | Có |  | Cách kiểm tra ưu đãi |
| `activation_note` | TEXT | Có |  | Lưu ý kích hoạt |
| `is_active` | BOOLEAN | Không | `true` | Trạng thái |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 3.4. Bảng `sims`

Lưu một SIM vật lý/eSIM có số thuê bao duy nhất.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh SIM |
| `category_id` | BIGINT UNSIGNED | Không | FK → `categories.id`, RESTRICT | Danh mục |
| `warehouse_id` | BIGINT UNSIGNED | Không | FK → `warehouses.id`, RESTRICT | Kho hiện tại |
| `service_package_id` | BIGINT UNSIGNED | Có | FK → `service_packages.id`, SET NULL | Gói cước chuẩn hóa |
| `sku` | VARCHAR(40) | Không | UK | Mã sản phẩm |
| `phone_number` | VARCHAR(10) | Không | UK | Số thuê bao |
| `prefix` | VARCHAR(4) | Không | IDX cùng `sim_type` | Đầu số |
| `sim_type` | VARCHAR(20) | Không | IDX cùng `prefix` | prepaid, postpaid, data, esim |
| `number_patterns` | JSON | Có |  | Mẫu số: lộc phát, thần tài, tứ quý... |
| `package_name` | VARCHAR(255) | Có |  | Tên gói cước |
| `data_allowance` | VARCHAR(255) | Có |  | Dung lượng data |
| `voice_minutes` | INT UNSIGNED | Không | `0` | Số phút thoại |
| `sms_allowance` | INT UNSIGNED | Không | `0` | Số SMS |
| `commitment_months` | SMALLINT UNSIGNED | Không | `0` | Số tháng cam kết |
| `monthly_fee` | BIGINT UNSIGNED | Không | `0` | Phí duy trì hằng tháng |
| `cost_price` | BIGINT UNSIGNED | Không | `0` | Giá vốn |
| `price` | BIGINT UNSIGNED | Không |  | Giá bán |
| `original_price` | BIGINT UNSIGNED | Có |  | Giá trước khuyến mại |
| `iccid` | VARCHAR(20) | Có | UK | Mã ICCID |
| `status` | VARCHAR(20) | Không | `available` | available, reserved, sold, inactive |
| `reserved_until` | TIMESTAMP | Có |  | Hạn giữ SIM |
| `is_featured` | BOOLEAN | Không | `false` | SIM nổi bật |
| `is_active` | BOOLEAN | Không | `true` | Được phép bán |
| `description` | TEXT | Có |  | Mô tả |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |
| `deleted_at` | TIMESTAMP | Có | Soft delete | Ngày xóa mềm |

Chỉ mục:

- `INDEX(status, is_active, price)`.
- `INDEX(prefix, sim_type)`.
- `INDEX(is_featured, created_at)`.

### 3.5. Bảng `inventory_transactions`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh giao dịch kho |
| `warehouse_id` | BIGINT UNSIGNED | Không | FK → `warehouses.id`, RESTRICT | Kho phát sinh |
| `sim_id` | BIGINT UNSIGNED | Không | FK → `sims.id`, CASCADE | SIM |
| `performed_by` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Người thực hiện |
| `type` | VARCHAR(20) | Không |  | import, reserve, release, sale, adjustment |
| `quantity` | SMALLINT | Không |  | Biến động số lượng |
| `reference_type` | VARCHAR(255) | Có | IDX ghép | Loại chứng từ tham chiếu |
| `reference_id` | BIGINT UNSIGNED | Có | IDX ghép | ID chứng từ |
| `note` | TEXT | Có |  | Ghi chú |
| `created_at` | TIMESTAMP | Không | CURRENT_TIMESTAMP | Thời điểm phát sinh |

Chỉ mục: `INDEX(reference_type, reference_id)` và `INDEX(warehouse_id, created_at)`.

## 4. Nhóm đơn hàng và thanh toán

### 4.1. Bảng `coupons`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh mã |
| `code` | VARCHAR(30) | Không | UK | Mã khách nhập |
| `name` | VARCHAR(255) | Không |  | Tên chương trình |
| `discount_type` | VARCHAR(20) | Không |  | fixed hoặc percent |
| `discount_value` | DECIMAL(12,2) | Không |  | Giá trị giảm |
| `minimum_order` | BIGINT UNSIGNED | Không | `0` | Giá trị đơn tối thiểu |
| `maximum_discount` | BIGINT UNSIGNED | Có |  | Mức giảm tối đa |
| `usage_limit` | INT UNSIGNED | Có |  | Tổng lượt dùng |
| `used_count` | INT UNSIGNED | Không | `0` | Số lượt đã dùng |
| `starts_at` | TIMESTAMP | Có |  | Bắt đầu |
| `ends_at` | TIMESTAMP | Có |  | Kết thúc |
| `is_active` | BOOLEAN | Không | `true` | Trạng thái |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

Chỉ mục: `INDEX(is_active, starts_at, ends_at)`.

### 4.2. Bảng `orders`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh nội bộ |
| `uuid` | CHAR(36) | Không | UK | Khóa công khai trên URL |
| `order_code` | VARCHAR(20) | Không | UK | Mã đơn hàng |
| `user_id` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Khách có tài khoản |
| `coupon_id` | BIGINT UNSIGNED | Có | FK → `coupons.id`, SET NULL | Mã giảm giá |
| `customer_name` | VARCHAR(255) | Không |  | Tên người mua tại thời điểm đặt |
| `customer_email` | VARCHAR(255) | Không |  | Email người mua |
| `customer_phone` | VARCHAR(15) | Không | IDX cùng `created_at` | Điện thoại |
| `fulfillment_type` | VARCHAR(20) | Không | `physical`, IDX | physical, esim hoặc mixed |
| `delivery_method` | VARCHAR(20) | Không | `shipping`, IDX | shipping, store_pickup hoặc digital |
| `province` | VARCHAR(255) | Không |  | Tỉnh/thành |
| `district` | VARCHAR(255) | Không |  | Quận/huyện |
| `ward` | VARCHAR(255) | Không |  | Phường/xã |
| `address_line` | VARCHAR(255) | Không |  | Địa chỉ chi tiết |
| `pickup_warehouse_id` | BIGINT UNSIGNED | Có | FK → `warehouses.id`, SET NULL | Cửa hàng khách chọn đến nhận SIM |
| `delivery_email` | VARCHAR(255) | Có |  | Email nhận QR eSIM |
| `device_model` | VARCHAR(255) | Có |  | Thiết bị dự kiến cài eSIM |
| `preferred_delivery_time` | VARCHAR(100) | Có |  | Khung giờ giao SIM vật lý |
| `physical_sim_confirmation` | BOOLEAN | Không | `false` | Xác nhận mua SIM vật lý |
| `esim_compatible` | BOOLEAN | Không | `false` | Xác nhận thiết bị hỗ trợ eSIM |
| `activation_consent` | BOOLEAN | Không | `false` | Đồng ý quy trình kích hoạt QR |
| `identity_verification_consent` | BOOLEAN | Không | `false` | Đồng ý xác minh chính chủ |
| `subtotal` | BIGINT UNSIGNED | Không |  | Tiền hàng |
| `discount` | BIGINT UNSIGNED | Không | `0` | Tiền giảm |
| `shipping_fee` | BIGINT UNSIGNED | Không | `0` | Phí giao |
| `total` | BIGINT UNSIGNED | Không |  | Tổng thanh toán |
| `status` | VARCHAR(20) | Không | `pending`, IDX | Trạng thái xử lý đơn |
| `payment_method` | VARCHAR(20) | Không |  | cod, store, vnpay hoặc momo |
| `payment_status` | VARCHAR(20) | Không | `pending`, IDX | pending, paid, failed, refunded |
| `customer_note` | TEXT | Có |  | Ghi chú khách |
| `admin_note` | TEXT | Có |  | Ghi chú nội bộ |
| `cancel_reason` | TEXT | Có |  | Lý do hủy |
| `confirmed_at` | TIMESTAMP | Có |  | Thời điểm xác nhận |
| `paid_at` | TIMESTAMP | Có |  | Thời điểm thanh toán |
| `completed_at` | TIMESTAMP | Có |  | Thời điểm hoàn tất |
| `created_at` | TIMESTAMP | Có |  | Ngày đặt |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

Chỉ mục:

- `INDEX(status, created_at)`.
- `INDEX(payment_status, created_at)`.
- `INDEX(customer_phone, created_at)`.
- `INDEX(fulfillment_type, created_at)`.
- `INDEX(delivery_method, created_at)`.

### 4.3. Bảng `order_items`

Lưu snapshot thông tin SIM tại thời điểm mua để lịch sử không bị thay đổi khi sản phẩm đổi tên/giá.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh dòng hàng |
| `order_id` | BIGINT UNSIGNED | Không | FK → `orders.id`, CASCADE | Đơn hàng |
| `sim_id` | BIGINT UNSIGNED | Có | FK → `sims.id`, SET NULL | SIM gốc |
| `sku` | VARCHAR(40) | Không |  | Snapshot SKU |
| `phone_number` | VARCHAR(10) | Không |  | Snapshot số thuê bao |
| `category_name` | VARCHAR(255) | Không |  | Snapshot danh mục |
| `package_name` | VARCHAR(255) | Có |  | Snapshot gói cước |
| `sim_type` | VARCHAR(20) | Có |  | Snapshot loại SIM |
| `fulfillment_type` | VARCHAR(20) | Không | `physical` | physical hoặc esim |
| `package_snapshot` | JSON | Có |  | Toàn bộ quyền lợi gói tại thời điểm mua |
| `unit_price` | BIGINT UNSIGNED | Không |  | Đơn giá |
| `quantity` | SMALLINT UNSIGNED | Không | `1` | Số lượng |
| `total` | BIGINT UNSIGNED | Không |  | Thành tiền |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

Ràng buộc: `UNIQUE(order_id, sim_id)`.

### 4.4. Bảng `payments`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh giao dịch |
| `order_id` | BIGINT UNSIGNED | Không | FK → `orders.id`, CASCADE | Đơn hàng |
| `provider` | VARCHAR(20) | Không | IDX cùng trạng thái/ngày | vnpay, momo |
| `request_id` | VARCHAR(255) | Không | UK | Mã yêu cầu duy nhất |
| `transaction_id` | VARCHAR(255) | Có | IDX | Mã giao dịch cổng thanh toán |
| `amount` | BIGINT UNSIGNED | Không |  | Số tiền VND |
| `status` | VARCHAR(20) | Không | `pending` | pending, paid, failed, refunded |
| `response_code` | VARCHAR(255) | Có |  | Mã phản hồi |
| `request_payload` | JSON | Có |  | Dữ liệu gửi đi |
| `response_payload` | JSON | Có |  | Dữ liệu callback/IPN |
| `paid_at` | TIMESTAMP | Có |  | Thời điểm trả tiền |
| `webhook_received_at` | TIMESTAMP | Có |  | Thời điểm nhận webhook |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

Chỉ mục: `INDEX(provider, status, created_at)`.

## 5. Nhóm khách hàng thân thiết

### 5.1. Bảng `membership_tiers`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh hạng |
| `name` | VARCHAR(255) | Không |  | Tên hạng |
| `slug` | VARCHAR(30) | Không | UK | Mã hạng |
| `rank` | SMALLINT UNSIGNED | Không | UK | Thứ bậc |
| `minimum_spend` | BIGINT UNSIGNED | Không | `0` | Chi tiêu tối thiểu |
| `minimum_orders` | INT UNSIGNED | Không | `0` | Số đơn tối thiểu |
| `point_multiplier` | DECIMAL(4,2) | Không | `1` | Hệ số tích điểm |
| `discount_percent` | DECIMAL(5,2) | Không | `0` | Phần trăm giảm thêm |
| `free_shipping` | BOOLEAN | Không | `false` | Miễn phí giao hàng |
| `priority_support` | BOOLEAN | Không | `false` | Hỗ trợ ưu tiên |
| `benefits` | JSON | Có |  | Danh sách quyền lợi |
| `color` | VARCHAR(20) | Không | `#64748b` | Màu nhận diện |
| `is_active` | BOOLEAN | Không | `true` | Trạng thái |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 5.2. Bảng `customer_memberships`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh thành viên |
| `user_id` | BIGINT UNSIGNED | Không | UK, FK → `users.id`, CASCADE | Khách hàng |
| `membership_tier_id` | BIGINT UNSIGNED | Không | FK → `membership_tiers.id`, RESTRICT | Hạng hiện tại |
| `points` | INT | Không | `0` | Số điểm khả dụng |
| `lifetime_spend` | BIGINT UNSIGNED | Không | `0` | Tổng chi tiêu |
| `yearly_spend` | BIGINT UNSIGNED | Không | `0` | Chi tiêu trong năm |
| `total_orders` | INT UNSIGNED | Không | `0` | Số đơn hợp lệ |
| `joined_at` | TIMESTAMP | Không | CURRENT_TIMESTAMP | Ngày tham gia |
| `upgraded_at` | TIMESTAMP | Có |  | Ngày nâng hạng |
| `expires_at` | TIMESTAMP | Có |  | Ngày hết hiệu lực |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 5.3. Bảng `loyalty_transactions`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh giao dịch điểm |
| `customer_membership_id` | BIGINT UNSIGNED | Không | FK → `customer_memberships.id`, CASCADE | Tài khoản thành viên |
| `user_id` | BIGINT UNSIGNED | Không | FK → `users.id`, CASCADE | Khách hàng |
| `order_id` | BIGINT UNSIGNED | Có | FK → `orders.id`, SET NULL | Đơn liên quan |
| `type` | VARCHAR(20) | Không |  | earn, redeem, adjust... |
| `points` | INT | Không |  | Điểm tăng/giảm |
| `balance_after` | INT | Không |  | Số dư sau giao dịch |
| `description` | VARCHAR(255) | Không |  | Nội dung |
| `metadata` | JSON | Có |  | Dữ liệu bổ sung |
| `created_at` | TIMESTAMP | Không | CURRENT_TIMESTAMP | Thời điểm phát sinh |

Chỉ mục: `INDEX(user_id, created_at)`.

## 6. Nhóm nội dung, CMS và cấu hình

### 6.1. Bảng `posts`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh bài |
| `author_id` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Tác giả |
| `title` | VARCHAR(255) | Không |  | Tiêu đề |
| `slug` | VARCHAR(255) | Không | UK | URL |
| `category` | VARCHAR(80) | Không | IDX | Chuyên mục |
| `excerpt` | TEXT | Có |  | Tóm tắt |
| `content` | LONGTEXT | Không |  | Nội dung bài |
| `cover_image` | VARCHAR(255) | Có |  | Ảnh bìa |
| `status` | VARCHAR(20) | Không | `draft`, IDX | draft/published |
| `is_featured` | BOOLEAN | Không | `false` | Nổi bật |
| `views` | BIGINT UNSIGNED | Không | `0` | Lượt xem |
| `seo_title` | VARCHAR(255) | Có |  | Tiêu đề SEO |
| `seo_description` | TEXT | Có |  | Mô tả SEO |
| `published_at` | TIMESTAMP | Có | IDX | Lịch xuất bản |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 6.2. Bảng `promotions`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh |
| `title` | VARCHAR(255) | Không |  | Tên chương trình |
| `slug` | VARCHAR(255) | Không | UK | URL |
| `badge` | VARCHAR(50) | Có |  | Nhãn hiển thị |
| `description` | TEXT | Có |  | Nội dung |
| `banner_image` | VARCHAR(255) | Có |  | Ảnh banner |
| `discount_type` | VARCHAR(20) | Có |  | fixed/percent |
| `discount_value` | DECIMAL(12,2) | Có |  | Giá trị giảm |
| `coupon_code` | VARCHAR(30) | Có | Liên kết logic | Mã coupon |
| `target_type` | VARCHAR(30) | Không | `all` | Đối tượng áp dụng |
| `target_value` | VARCHAR(255) | Có |  | Giá trị mục tiêu |
| `minimum_tier_slug` | VARCHAR(30) | Có | Liên kết logic | Hạng tối thiểu |
| `rules` | JSON | Có |  | Điều kiện chi tiết |
| `starts_at` | TIMESTAMP | Có | IDX | Bắt đầu |
| `ends_at` | TIMESTAMP | Có | IDX | Kết thúc |
| `is_featured` | BOOLEAN | Không | `false` | Nổi bật |
| `is_active` | BOOLEAN | Không | `true` | Trạng thái |
| `sort_order` | SMALLINT UNSIGNED | Không | `0` | Thứ tự |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 6.3. Bảng `page_sections`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh khối |
| `page` | VARCHAR(50) | Không | `home`, IDX | Trang hiển thị |
| `type` | VARCHAR(40) | Không |  | Loại khối |
| `name` | VARCHAR(255) | Không |  | Tên quản trị |
| `title` | VARCHAR(255) | Có |  | Tiêu đề |
| `subtitle` | VARCHAR(255) | Có |  | Phụ đề |
| `content` | JSON | Có |  | Nội dung động |
| `image` | VARCHAR(255) | Có |  | Ảnh |
| `link_text` | VARCHAR(255) | Có |  | Nhãn nút |
| `link_url` | VARCHAR(255) | Có |  | Đường dẫn |
| `settings` | JSON | Có |  | Cấu hình trình bày |
| `audience` | VARCHAR(30) | Không | `all` | Nhóm người xem |
| `starts_at` | TIMESTAMP | Có |  | Bắt đầu hiển thị |
| `ends_at` | TIMESTAMP | Có |  | Kết thúc hiển thị |
| `sort_order` | SMALLINT UNSIGNED | Không | `0` | Thứ tự |
| `is_active` | BOOLEAN | Không | `true` | Trạng thái |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

Chỉ mục: `INDEX(page, is_active, sort_order)`.

### 6.4. Bảng `settings`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh |
| `group` | VARCHAR(40) | Không | `general`, IDX | Nhóm cấu hình |
| `key` | VARCHAR(255) | Không | UK | Khóa |
| `value` | TEXT | Có |  | Giá trị |
| `type` | VARCHAR(20) | Không | `string` | Kiểu dữ liệu |
| `is_public` | BOOLEAN | Không | `false`, IDX | Có thể hiển thị phía người dùng |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

Chỉ mục: `INDEX(group, is_public)`.

## 7. Nhóm hỗ trợ khách hàng

### 7.1. Bảng `support_conversations`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh |
| `uuid` | CHAR(36) | Không | UK | Khóa công khai |
| `user_id` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Khách có tài khoản |
| `assigned_to` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Nhân viên phụ trách |
| `subject` | VARCHAR(255) | Không |  | Chủ đề |
| `customer_name` | VARCHAR(255) | Không |  | Tên khách |
| `customer_email` | VARCHAR(255) | Không |  | Email |
| `customer_phone` | VARCHAR(15) | Có |  | Điện thoại |
| `channel` | VARCHAR(20) | Không | `web` | web/chat/zalo/... |
| `status` | VARCHAR(20) | Không | `open`, IDX | Trạng thái |
| `priority` | VARCHAR(20) | Không | `normal`, IDX | Mức ưu tiên |
| `last_message_at` | TIMESTAMP | Có | IDX | Tin cuối |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

### 7.2. Bảng `support_messages`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | Định danh tin |
| `support_conversation_id` | BIGINT UNSIGNED | Không | FK → `support_conversations.id`, CASCADE | Hội thoại |
| `user_id` | BIGINT UNSIGNED | Có | FK → `users.id`, SET NULL | Người gửi |
| `sender_type` | VARCHAR(20) | Không |  | customer/staff/bot |
| `message` | TEXT | Không |  | Nội dung |
| `attachments` | JSON | Có |  | Tệp đính kèm |
| `is_internal` | BOOLEAN | Không | `false` | Ghi chú nội bộ |
| `read_at` | TIMESTAMP | Có |  | Đã đọc |
| `created_at` | TIMESTAMP | Có | IDX cùng hội thoại | Ngày gửi |
| `updated_at` | TIMESTAMP | Có |  | Ngày cập nhật |

Chỉ mục: `INDEX(support_conversation_id, created_at)`.

## 8. Các bảng hạ tầng Laravel

### 8.1. Bảng `password_reset_tokens`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `email` | VARCHAR(255) | Không | PK | Email yêu cầu đặt lại |
| `token` | VARCHAR(255) | Không |  | Token đã băm |
| `created_at` | TIMESTAMP | Có |  | Ngày tạo |

### 8.2. Bảng `sessions`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | VARCHAR(255) | Không | PK | ID phiên |
| `user_id` | BIGINT UNSIGNED | Có | IDX, không FK | Người đăng nhập |
| `ip_address` | VARCHAR(45) | Có |  | Địa chỉ IP |
| `user_agent` | TEXT | Có |  | Trình duyệt |
| `payload` | LONGTEXT | Không |  | Dữ liệu session |
| `last_activity` | INT | Không | IDX | Lần hoạt động cuối |

### 8.3. Bảng `cache`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `key` | VARCHAR(255) | Không | PK | Khóa cache |
| `value` | MEDIUMTEXT | Không |  | Giá trị |
| `expiration` | BIGINT | Không | IDX | Hạn dùng |

### 8.4. Bảng `cache_locks`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `key` | VARCHAR(255) | Không | PK | Khóa |
| `owner` | VARCHAR(255) | Không |  | Chủ sở hữu lock |
| `expiration` | BIGINT | Không | IDX | Hạn lock |

### 8.5. Bảng `jobs`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | ID job |
| `queue` | VARCHAR(255) | Không | IDX | Tên hàng đợi |
| `payload` | LONGTEXT | Không |  | Dữ liệu job |
| `attempts` | SMALLINT UNSIGNED | Không |  | Số lần chạy |
| `reserved_at` | INT UNSIGNED | Có |  | Thời điểm giữ |
| `available_at` | INT UNSIGNED | Không |  | Thời điểm sẵn sàng |
| `created_at` | INT UNSIGNED | Không |  | Thời điểm tạo |

### 8.6. Bảng `job_batches`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | VARCHAR(255) | Không | PK | ID batch |
| `name` | VARCHAR(255) | Không |  | Tên batch |
| `total_jobs` | INT | Không |  | Tổng job |
| `pending_jobs` | INT | Không |  | Job chờ |
| `failed_jobs` | INT | Không |  | Job lỗi |
| `failed_job_ids` | LONGTEXT | Không |  | Danh sách job lỗi |
| `options` | MEDIUMTEXT | Có |  | Cấu hình |
| `cancelled_at` | INT | Có |  | Thời điểm hủy |
| `created_at` | INT | Không |  | Thời điểm tạo |
| `finished_at` | INT | Có |  | Thời điểm xong |

### 8.7. Bảng `failed_jobs`

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | BIGINT UNSIGNED | Không | PK, tự tăng | ID |
| `uuid` | VARCHAR(255) | Không | UK | UUID |
| `connection` | VARCHAR(255) | Không | IDX cùng queue/ngày | Kết nối |
| `queue` | VARCHAR(255) | Không | IDX cùng connection/ngày | Hàng đợi |
| `payload` | LONGTEXT | Không |  | Dữ liệu |
| `exception` | LONGTEXT | Không |  | Chi tiết lỗi |
| `failed_at` | TIMESTAMP | Không | CURRENT_TIMESTAMP | Thời điểm lỗi |

### 8.8. Bảng `migrations`

Bảng do Laravel tự tạo để ghi nhận migration nào đã được chạy.

| Trường | Kiểu | Null | Khóa / mặc định | Mô tả |
|---|---|---:|---|---|
| `id` | INT UNSIGNED | Không | PK, tự tăng | Định danh |
| `migration` | VARCHAR(255) | Không |  | Tên file migration |
| `batch` | INT | Không |  | Đợt chạy migration |

## 9. Tóm tắt quan hệ và chính sách xóa

| Quan hệ | Bội số | Chính sách |
|---|---|---|
| User – Role | N–N qua `role_user` | Xóa user/role sẽ xóa dòng trung gian |
| Role – Permission | N–N qua `permission_role` | Xóa role/quyền sẽ xóa dòng trung gian |
| User – Address | 1–N | Xóa user sẽ xóa địa chỉ |
| User – Order | 1–N, order có thể không có user | Xóa user giữ đơn và đặt FK thành NULL |
| Category – SIM | 1–N | Không cho xóa danh mục đang có SIM |
| Warehouse – SIM | 1–N | Không cho xóa kho đang có SIM |
| SIM – Inventory transaction | 1–N | Xóa SIM sẽ xóa lịch sử liên quan theo FK hiện tại |
| Order – Order item | 1–N | Xóa đơn sẽ xóa dòng hàng |
| SIM – Order item | 1–N, nullable | Xóa SIM giữ snapshot dòng hàng |
| Order – Payment | 1–N | Xóa đơn sẽ xóa giao dịch |
| User – Customer membership | 1–0..1 | Xóa user sẽ xóa hồ sơ thành viên |
| Membership tier – Customer membership | 1–N | Không cho xóa hạng đang được dùng |
| Conversation – Message | 1–N | Xóa hội thoại sẽ xóa tin nhắn |
| User – Notification preference | 1–0..1 | Xóa user sẽ xóa cấu hình |
| User – Notification | 1–N logic polymorphic | Không có FK vật lý |

## 10. Ghi chú thiết kế

1. `orders` và `order_items` lưu snapshot tên khách, địa chỉ, số SIM và giá tại thời điểm đặt hàng để bảo toàn lịch sử.
2. `payments.request_id` duy nhất giúp chống xử lý trùng yêu cầu thanh toán.
3. `inventory_transactions` là sổ biến động kho; trạng thái hiện tại nằm ở `sims.status`.
4. Phân quyền sử dụng RBAC gồm `users`, `roles`, `permissions` và hai bảng trung gian.
5. `notifications` dùng cơ chế polymorphic chuẩn Laravel; thông báo khách hàng và quản trị được tách bằng người nhận và dữ liệu điều hướng.
6. Nội dung trang chủ được quản trị động qua `page_sections`, không cần sửa trực tiếp Blade cho mỗi banner/khối nội dung.
7. Dữ liệu thành viên được tách thành cấu hình hạng, hồ sơ tích lũy và sổ giao dịch điểm để dễ kiểm tra đối soát.
