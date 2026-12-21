# PHÂN TÍCH VÀ THIẾT KẾ HỆ THỐNG THƯƠNG MẠI ĐIỆN TỬ SIM SỐ VIETTEL

## 1. Tổng quan đề tài

### 1.1. Tên đề tài

**Phân tích, thiết kế và xây dựng website thương mại điện tử kinh doanh SIM số Viettel sử dụng PHP Laravel.**

### 1.2. Bài toán

Hoạt động kinh doanh SIM số có đặc thù khác sản phẩm thông thường:

- Mỗi số điện thoại là một sản phẩm duy nhất, số lượng tồn kho bằng một.
- SIM cần được giữ chỗ trong lúc khách thanh toán để tránh bán trùng.
- Giá phụ thuộc đầu số, cấu trúc số đẹp, gói cước và loại thuê bao.
- Dữ liệu ICCID và trạng thái kích hoạt cần được quản lý chặt chẽ.
- Đơn hàng liên quan đồng thời tới bán hàng, thanh toán, kho và đăng ký chính chủ.
- Website phải hỗ trợ khách tìm số nhanh trên cả máy tính và điện thoại.

Hệ thống được thiết kế như một nền tảng thương mại điện tử chuyên biệt thay vì một trang giới thiệu SIM đơn giản.

### 1.3. Mục tiêu

1. Tạo trải nghiệm tìm kiếm và mua SIM trực tuyến chuyên nghiệp.
2. Quản lý vòng đời của từng SIM từ nhập kho, giữ chỗ đến xuất bán.
3. Quản lý tập trung khách hàng, nhân viên, kho, đơn hàng và thanh toán.
4. Tích hợp VNPAY/MoMo có xác minh chữ ký.
5. Cung cấp REST API cho ứng dụng mobile hoặc đối tác.
6. Đảm bảo mã nguồn dễ đọc, dễ kiểm thử và dễ mở rộng.

### 1.4. Phạm vi

Trong phạm vi:

- Bán SIM trả trước, trả sau, SIM Data và eSIM.
- Website khách hàng và trang quản trị.
- Thanh toán COD, VNPAY, MoMo.
- Quản lý tồn kho theo từng SIM.
- API danh mục, SIM và tạo đơn.
- Dữ liệu mẫu phục vụ demo.

Ngoài phạm vi phiên bản đồ án:

- Kết nối trực tiếp hệ thống kích hoạt thuê bao của nhà mạng.
- eKYC thật với căn cước công dân.
- Đối soát ngân hàng tự động theo lô.
- Ứng dụng mobile native.

## 2. Đối tượng sử dụng và phân quyền

| Vai trò | Quyền chính |
|---|---|
| Khách vãng lai | Xem, lọc SIM, giỏ hàng, đặt hàng |
| Khách hàng | Toàn bộ quyền khách vãng lai, xem lịch sử đơn |
| Nhân viên bán hàng | Xem dashboard, SIM và xử lý đơn hàng |
| Nhân viên kho | Xem dashboard, SIM, kho và giao dịch kho |
| Quản lý | Quản lý bán hàng, khách hàng, nhân sự, cấu hình |
| Quản trị viên | Toàn quyền hệ thống |

Middleware `auth` xác thực người dùng; middleware `role` kiểm tra vai trò trước khi truy cập vùng quản trị.

## 3. Yêu cầu chức năng

### 3.1. Phân hệ khách hàng

- Đăng ký, đăng nhập, đăng xuất.
- Xem trang chủ, danh mục, SIM nổi bật.
- Tìm theo chuỗi số.
- Lọc theo đầu số, loại SIM, dạng số, danh mục và giá.
- Sắp xếp theo mới nhất, giá, số điện thoại.
- Xem thông tin SIM và SIM tương tự.
- Thêm/xóa SIM trong giỏ.
- Nhập thông tin nhận hàng và mã ưu đãi.
- Chọn COD/VNPAY/MoMo.
- Xem kết quả và lịch sử đơn hàng.

### 3.2. Phân hệ quản trị

- Dashboard và chỉ số kinh doanh.
- CRUD SIM.
- Quản lý kho và người phụ trách.
- Tra cứu giao dịch nhập, giữ, trả và xuất SIM.
- Quản lý đơn hàng, thanh toán và trạng thái giao hàng.
- Quản lý khách hàng, nhân viên, vai trò và trạng thái.
- Cấu hình website.
- Ghi audit log.

### 3.3. Phân hệ tích hợp

- REST API v1.
- Tạo URL thanh toán.
- Xác minh callback/return/IPN.
- Rate limit API, đăng nhập và checkout.

## 4. Yêu cầu phi chức năng

| Nhóm | Yêu cầu |
|---|---|
| Bảo mật | CSRF, hash mật khẩu, validation, RBAC, rate limit, xác minh HMAC |
| Toàn vẹn | Transaction và khóa bản ghi khi đặt SIM |
| Hiệu năng | Index trên trạng thái, giá, đầu số, thời gian và mã tra cứu |
| UX | Responsive, trạng thái rõ ràng, form có thông báo lỗi, thao tác ngắn |
| Bảo trì | Enum, Form Request, Action, Service, API Resource, test tự động |
| Mở rộng | API versioning, PaymentGateway contract, cấu hình qua `.env` |

## 5. Use case

```mermaid
flowchart LR
    Guest[Khách vãng lai] --> Search[Tìm và lọc SIM]
    Guest --> Cart[Quản lý giỏ hàng]
    Guest --> Checkout[Đặt hàng]
    Customer[Khách hàng] --> Search
    Customer --> Checkout
    Customer --> History[Xem lịch sử đơn]
    Staff[Nhân viên] --> Orders[Xử lý đơn hàng]
    WarehouseStaff[Nhân viên kho] --> Inventory[Quản lý kho SIM]
    Manager[Quản lý] --> Users[Quản lý khách hàng và nhân sự]
    Manager --> Reports[Theo dõi dashboard]
    Admin[Quản trị viên] --> Settings[Cấu hình hệ thống]
    Admin --> Users
    Admin --> Inventory
    Admin --> Orders
    Checkout --> Payment[VNPAY / MoMo / COD]
```

### Luồng đặt hàng chính

1. Khách tìm và chọn SIM.
2. Hệ thống thêm mã SIM vào session cart.
3. Khách nhập thông tin nhận hàng, coupon và phương thức thanh toán.
4. Server validation toàn bộ dữ liệu.
5. `CreateOrderAction` mở database transaction.
6. SIM được truy vấn bằng `lockForUpdate`.
7. Hệ thống kiểm tra SIM còn bán, tính tiền trên server và tạo đơn.
8. SIM chuyển sang `reserved`; giao dịch kho loại `reserve` được tạo.
9. COD chuyển thẳng đến trang hoàn tất.
10. VNPAY/MoMo tạo bản ghi payment và URL thanh toán.
11. Callback hợp lệ cập nhật payment, order và SIM thành `sold`.
12. Giao dịch kho loại `sale` được ghi nhận.

## 6. Kiến trúc hệ thống

```mermaid
flowchart TB
    Browser[Trình duyệt / Mobile] --> Routes[Web routes & API routes]
    Routes --> Middleware[Auth, Role, CSRF, Rate Limit]
    Middleware --> Controllers[Controller]
    Controllers --> Requests[Form Request Validation]
    Controllers --> Actions[Domain Actions]
    Controllers --> Services[Cart & Payment Services]
    Actions --> Models[Eloquent Models]
    Services --> Models
    Models --> DB[(SQLite / MySQL)]
    Services --> Gateways[VNPAY / MoMo]
    Controllers --> Views[Blade + Tailwind]
    Controllers --> Resources[JSON Resources]
```

### Trách nhiệm các lớp

- **Route:** định nghĩa URL và middleware.
- **Controller:** tiếp nhận request, điều phối nghiệp vụ và trả response.
- **Form Request:** authorize và validation.
- **Action:** đóng gói use case có transaction như tạo đơn, hoàn tất thanh toán.
- **Service:** nghiệp vụ hạ tầng có thể thay thế, ví dụ giỏ hàng/cổng thanh toán.
- **Model:** dữ liệu, cast, relationship và hành vi gần dữ liệu.
- **Resource:** định dạng JSON ổn định.
- **View:** trình bày và tương tác người dùng.

## 7. Thiết kế cơ sở dữ liệu

### 7.1. ERD

```mermaid
erDiagram
    USERS ||--o{ ADDRESSES : has
    USERS ||--o{ ORDERS : places
    USERS ||--o{ WAREHOUSES : manages
    USERS ||--o{ INVENTORY_TRANSACTIONS : performs
    USERS ||--o{ AUDIT_LOGS : creates

    CATEGORIES ||--o{ SIMS : classifies
    WAREHOUSES ||--o{ SIMS : stores
    WAREHOUSES ||--o{ INVENTORY_TRANSACTIONS : records
    SIMS ||--o{ INVENTORY_TRANSACTIONS : changes
    SIMS ||--o{ ORDER_ITEMS : appears_in

    COUPONS ||--o{ ORDERS : applies_to
    ORDERS ||--|{ ORDER_ITEMS : contains
    ORDERS ||--o{ PAYMENTS : has

    USERS {
        bigint id PK
        string code UK
        string name
        string email UK
        string phone UK
        string password
        string role
        string status
        string department
        string position
    }
    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        boolean is_active
        smallint sort_order
    }
    WAREHOUSES {
        bigint id PK
        string code UK
        string name
        bigint manager_id FK
        boolean is_active
    }
    SIMS {
        bigint id PK
        bigint category_id FK
        bigint warehouse_id FK
        string sku UK
        string phone_number UK
        string iccid UK
        string sim_type
        json number_patterns
        bigint price
        string status
        timestamp reserved_until
    }
    ORDERS {
        bigint id PK
        uuid uuid UK
        string order_code UK
        bigint user_id FK
        bigint coupon_id FK
        bigint total
        string status
        string payment_method
        string payment_status
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint sim_id FK
        string phone_number
        bigint unit_price
        bigint total
    }
    PAYMENTS {
        bigint id PK
        bigint order_id FK
        string provider
        string request_id UK
        string transaction_id
        bigint amount
        string status
    }
    INVENTORY_TRANSACTIONS {
        bigint id PK
        bigint warehouse_id FK
        bigint sim_id FK
        bigint performed_by FK
        string type
        smallint quantity
        string reference_type
        bigint reference_id
    }
```

### 7.2. Mô tả bảng nghiệp vụ

#### `users`

Lưu chung khách hàng và nhân viên. Trường `role` phân biệt `admin`, `manager`, `sales`, `warehouse`, `customer`; `status` kiểm soát khả năng hoạt động.

#### `categories`

Danh mục kinh doanh. `slug` dùng trên URL và API.

#### `warehouses`

Điểm lưu trữ SIM; liên kết quản lý kho thông qua `manager_id`.

#### `sims`

Bảng sản phẩm trung tâm. `phone_number`, `sku`, `iccid` là duy nhất. `number_patterns` dùng JSON để một SIM có nhiều đặc điểm như “Lộc phát”, “Dễ nhớ”. `reserved_until` phục vụ giữ số.

#### `inventory_transactions`

Sổ cái kho bất biến theo thời gian:

- `import`: nhập SIM.
- `reserve`: giữ SIM cho đơn.
- `release`: trả SIM về kho.
- `sale`: xác nhận xuất bán.
- `adjustment`: điều chỉnh nghiệp vụ.

`reference_type` và `reference_id` liên kết mềm với chứng từ nguồn.

#### `orders`

Lưu snapshot thông tin người nhận, tổng tiền và hai trạng thái độc lập: trạng thái thực hiện đơn và trạng thái thanh toán.

#### `order_items`

Lưu snapshot SKU, số điện thoại, danh mục, gói cước và giá tại thời điểm mua. Vì vậy lịch sử đơn không thay đổi khi sản phẩm được chỉnh sửa.

#### `payments`

Lưu request ID, mã giao dịch nhà cung cấp, số tiền, payload gửi/nhận và thời điểm callback.

#### `coupons`

Hỗ trợ giảm cố định/phần trăm, đơn tối thiểu, mức giảm tối đa, giới hạn lượt và thời gian hiệu lực.

#### `settings`

Key-value theo nhóm, có kiểu dữ liệu và cờ công khai.

#### `audit_logs`

Lưu người thao tác, hành động, đối tượng, dữ liệu cũ/mới, IP và user agent.

### 7.3. Khóa và ràng buộc

- PK: khóa số tự tăng `id`.
- UK: email, phone, code, slug, SKU, số SIM, ICCID, order code, UUID, request ID.
- FK dùng `restrict`, `cascade` hoặc `nullOnDelete` tùy ý nghĩa nghiệp vụ.
- Soft delete cho SIM để bảo toàn lịch sử.
- Composite index tối ưu lọc SIM và báo cáo đơn.

## 8. Thiết kế trạng thái

### 8.1. SIM

```mermaid
stateDiagram-v2
    [*] --> available
    available --> reserved: Tạo đơn
    reserved --> sold: Thanh toán/xác nhận bán
    reserved --> available: Hủy hoặc thanh toán lỗi
    available --> inactive: Ngừng kinh doanh
    inactive --> available: Kích hoạt lại
```

### 8.2. Đơn hàng

`pending → confirmed → processing → shipping → completed`

Đơn có thể sang `cancelled` trước khi hoàn tất. Khi hủy, SIM đang `reserved` được trả về `available` và tạo giao dịch `release`.

### 8.3. Thanh toán

`pending → paid | failed | refunded`

Trạng thái thanh toán tách khỏi trạng thái giao hàng để tránh nhập nhằng nghiệp vụ.

## 9. Thiết kế thanh toán

### 9.1. Payment Gateway

`PaymentGateway` là contract chung. `PaymentManager` chọn `VnpayGateway` hoặc `MomoGateway` dựa trên enum. Thiết kế này tuân thủ Open/Closed Principle: có thể thêm ZaloPay bằng một gateway mới mà không sửa checkout.

### 9.2. VNPAY

- Tạo payload theo phiên bản `2.1.0`.
- Số tiền gửi theo đơn vị x100.
- Sắp xếp key và ký HMAC-SHA512.
- Callback loại bỏ trường chữ ký trước khi tính lại.
- Chỉ ghi nhận thành công khi chữ ký, response code và transaction status đều hợp lệ.

### 9.3. MoMo

- Request type `captureWallet`.
- Raw signature đúng thứ tự trường theo giao thức.
- Ký HMAC-SHA256.
- Callback được kiểm tra độc lập trước khi cập nhật dữ liệu.

### 9.4. Chống ghi nhận sai

- Tìm payment theo `request_id` duy nhất.
- Khóa payment bằng `lockForUpdate`.
- So sánh chính xác số tiền.
- Callback có tính idempotent: payment đã `paid` sẽ không xuất kho lần hai.
- Payload phản hồi được lưu để đối soát.

## 10. Thiết kế API

- Version trong URL: `/api/v1`.
- API Resource tách cấu trúc JSON khỏi model.
- Validation bằng Form Request.
- Phân trang cho danh sách.
- HTTP 201 khi tạo đơn.
- Rate limit theo user hoặc IP.
- API đặt hàng dùng chung `CreateOrderAction` với website, tránh lặp logic.

API đọc sản phẩm là public. API tạo đơn public để hỗ trợ khách vãng lai nhưng bị giới hạn tần suất. Trong giai đoạn triển khai đối tác, có thể bổ sung Sanctum và scope.

## 11. Thiết kế UI/UX

### Website khách hàng

- Màu đỏ thương hiệu kết hợp nền trắng/xám đậm.
- Header sticky, CTA rõ ràng.
- Số điện thoại dùng kích thước lớn, dễ so sánh.
- Bộ lọc đặt bên trái trên desktop, xếp dọc trên mobile.
- Card SIM thống nhất: loại, số, dạng số, giá, gói và CTA.
- Checkout chia hai khối thông tin và tổng đơn.
- Flash message phản hồi ngay sau thao tác.

### Trang quản trị

- Sidebar theo nhóm “Điều hành” và “Hệ thống”.
- Dashboard ưu tiên KPI và đơn mới.
- Bảng dữ liệu có tìm kiếm/lọc/phân trang.
- Form dùng cùng design system.
- Responsive: sidebar chuyển thành menu gọn trên màn hình nhỏ.

### Nguyên tắc

- Consistency: nút, input, card dùng component CSS chung.
- Visibility: trạng thái đơn/SIM/thanh toán luôn có nhãn.
- Error prevention: validation server, enum và logic kiểm tra.
- Minimal steps: từ chọn SIM đến checkout chỉ vài thao tác.

## 12. Bảo mật và toàn vẹn dữ liệu

- Mật khẩu được hash bởi Laravel.
- CSRF cho mọi form web; chỉ IPN MoMo được loại trừ vì gọi từ bên ngoài.
- Validation email, số điện thoại Việt Nam và enum.
- Phân quyền vai trò tại middleware.
- Rate limit đăng nhập, checkout và API.
- Không tin giá gửi từ client; server tự truy vấn và tính lại.
- Transaction và row lock ngăn bán trùng.
- Xác minh chữ ký VNPAY/MoMo bằng `hash_equals`.
- Credential nằm trong `.env`, không nằm trong source.
- Query dùng Eloquent/Query Builder, giảm nguy cơ SQL injection.
- Blade escape dữ liệu mặc định, giảm XSS.

## 13. Kiểm thử

Các nhóm test:

- Catalog chỉ hiển thị SIM phù hợp.
- Checkout COD tạo đúng đơn, item và giữ SIM.
- Validation checkout.
- Người chưa đăng nhập/khách hàng không vào được admin.
- Admin tạo SIM hợp lệ và có audit log.
- API lọc và trả dữ liệu SIM.
- Chữ ký VNPAY HMAC-SHA512.
- Chữ ký MoMo HMAC-SHA256.
- Callback sai chữ ký bị từ chối an toàn.
- Hủy đơn trả SIM về kho và tạo giao dịch `release`.

## 14. Dữ liệu mẫu

- 30 số Viettel thuộc các đầu 032–039, 086, 096–098.
- Giá từ phân khúc phổ thông đến SIM đẹp cao cấp.
- 5 danh mục.
- 3 kho tại TP.HCM, Hà Nội và Đà Nẵng.
- Gói SD90, V120B, 5G150.
- 2 coupon thực tế.
- 12 khách hàng và nhiều nhân viên.
- Đơn hàng/thanh toán với nhiều trạng thái.

## 15. Hướng phát triển

1. Sanctum cho API đối tác/mobile.
2. Queue cho email, SMS và webhook.
3. Job tự động giải phóng SIM hết thời gian giữ chỗ.
4. eKYC và upload hồ sơ chính chủ.
5. Elasticsearch/Meilisearch cho tìm kiếm số nâng cao.
6. Báo cáo lợi nhuận, doanh thu theo kho/nhân viên/kênh.
7. Đối soát và hoàn tiền tự động.
8. Cache danh mục và SIM nổi bật bằng Redis.
9. Object storage cho chứng từ.
10. CI/CD, Docker app image và triển khai HTTPS production.

## 16. Kết luận

Thiết kế tập trung đúng đặc thù “mỗi SIM là một sản phẩm duy nhất”, bảo đảm không bán trùng và theo dõi được toàn bộ vòng đời SIM. Cấu trúc MVC kết hợp Action/Service giúp mã nguồn rõ ràng; schema có khóa, quan hệ và index phù hợp; UI có cả trải nghiệm khách hàng và vận hành nội bộ; API và payment gateway tạo nền tảng mở rộng thành hệ thống thực tế.
