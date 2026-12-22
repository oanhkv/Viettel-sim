# PHÂN TÍCH VÀ THIẾT KẾ HỆ THỐNG THƯƠNG MẠI ĐIỆN TỬ SIM SỐ VIETTEL

## 1. Tổng quan đề tài

### 1.1. Tên đề tài

**Phân tích, thiết kế và xây dựng website thương mại điện tử kinh doanh SIM số Viettel sử dụng PHP Laravel.**

### 1.2. Bài toán

Kinh doanh SIM có các đặc thù khác sản phẩm thông thường:

- Mỗi số điện thoại là một sản phẩm duy nhất, tồn kho bằng một.
- SIM phải được giữ chỗ khi khách thanh toán để không bán trùng.
- Giá phụ thuộc đầu số, cấu trúc số đẹp, gói cước và loại thuê bao.
- ICCID, kho lưu trữ và trạng thái kích hoạt cần được quản lý chặt.
- Đơn hàng liên quan đồng thời tới khách hàng, thanh toán, kho, ưu đãi và đăng ký chính chủ.
- Doanh nghiệp cần nội dung quảng bá, chăm sóc khách hàng, phân quyền nhân sự và chương trình hội viên.

Hệ thống vì vậy được thiết kế như một nền tảng thương mại điện tử chuyên biệt, không chỉ là trang giới thiệu SIM.

### 1.3. Mục tiêu

1. Tạo trải nghiệm tìm kiếm, so sánh và mua SIM chuyên nghiệp.
2. Quản lý vòng đời từng SIM từ nhập kho, giữ chỗ, xuất bán đến hoàn trả.
3. Quản lý khách hàng, nhân sự, vai trò, kho, đơn và thanh toán tập trung.
4. Cho phép quản trị nội dung trang bán hàng, tin tức và khuyến mại.
5. Xây dựng loyalty/VIP để tăng tỷ lệ khách quay lại.
6. Cung cấp trung tâm thông báo và hộp thư chăm sóc khách hàng.
7. Tích hợp VNPAY/MoMo có xác minh chữ ký và chế độ demo.
8. Cung cấp REST API, mã nguồn sạch, dễ kiểm thử và mở rộng.

### 1.4. Phạm vi

**Trong phạm vi:** SIM trả trước, trả sau, Data, eSIM; website khách hàng; trang quản trị; RBAC; kho; đơn hàng; COD/thanh toán tại cửa hàng/VNPAY/MoMo; CMS; tin tức; khuyến mại; loyalty; thông báo; CSKH; API catalog/tạo đơn; dữ liệu mẫu.

**Ngoài phạm vi bản đồ án:** kết nối trực tiếp hệ thống kích hoạt thuê bao Viettel, eKYC CCCD thật, gửi SMS/Zalo production khi chưa có credential, đối soát ngân hàng theo lô và ứng dụng mobile native.

## 2. Đối tượng sử dụng và RBAC

Hệ thống sử dụng mô hình **User – Role – Permission** nhiều-nhiều. Một người dùng có thể có nhiều vai trò; quyền thực tế là hợp các permission thuộc những vai trò đang hoạt động.

| Vai trò | Phạm vi chính |
|---|---|
| Khách vãng lai | Duyệt SIM, giỏ hàng, checkout, tin tức, khuyến mại, gửi yêu cầu hỗ trợ |
| Khách hàng | Quyền khách vãng lai + đơn hàng, hội viên, thông báo, hội thoại hỗ trợ |
| Nhân viên bán hàng | Xem/cập nhật đơn, xem SIM, phản hồi CSKH |
| Quản lý bán hàng | Điều hành đơn hàng, sản phẩm, khách hàng, CSKH, hội viên |
| Nhân viên kho | Xem/cập nhật SIM, xem kho và đơn cần xuất |
| Quản lý kho | Quản lý sản phẩm, tồn kho, điểm kho và luồng xuất |
| Marketing | Tin tức, khuyến mại, CMS trang bán hàng |
| Chăm sóc khách hàng | Khách hàng, hội thoại, đơn và hội viên |
| Kế toán | Đơn, thanh toán và báo cáo |
| Quản trị hệ thống | Người dùng, vai trò, cấu hình, audit |
| Quản trị tối cao | Toàn quyền và bypass permission |

Các module có permission riêng: dashboard, orders, sims, warehouses, users, news, promotions, cms, memberships, support, roles, settings, reports, audit. Menu admin được sinh động theo quyền; middleware `permission:*` kiểm tra lại ở server.

## 3. Yêu cầu chức năng

### 3.1. Website khách hàng

- Đăng ký, đăng nhập, đăng xuất.
- Trang chủ có banner, campaign, danh mục, SIM nổi bật, bộ số tài lộc, tin tức và ưu đãi.
- Tìm số; lọc đầu số, loại, dạng số, danh mục, khoảng giá; sắp xếp kết quả.
- Xem chi tiết SIM, gói cước và SIM liên quan.
- Giỏ hàng theo session.
- Checkout cho thành viên hoặc khách vãng lai, coupon, phí vận chuyển, COD khi giao tận nơi, thanh toán tại cửa hàng, VNPAY/MoMo.
- Xem lịch sử và chi tiết đơn hàng.
- Xem tin tức và chương trình khuyến mại.
- Xem hạng hội viên, quyền lợi, tiến độ nâng hạng, số điểm và lịch sử điểm.
- Trung tâm thông báo, đánh dấu đã đọc, tùy chọn kênh nhận.
- Tạo ticket hỗ trợ, xem hội thoại và phản hồi.
- Liên hệ nhanh qua Zalo OA/Messenger theo cấu hình.

### 3.2. Trung tâm quản trị

- Dashboard KPI, doanh thu, đơn chờ, tồn kho.
- CRUD SIM và đầy đủ thuộc tính thương mại/kho.
- Quản lý kho và nhật ký nhập, giữ, trả, bán.
- Xử lý vòng đời đơn hàng và thanh toán.
- Quản lý khách hàng, nhân sự, trạng thái, nhiều vai trò.
- Tạo/sửa vai trò và ma trận permission.
- CRUD tin tức, trạng thái xuất bản, SEO.
- CRUD khuyến mại, thời gian, nhóm mục tiêu, coupon và hạng áp dụng.
- CMS bố cục trang bán hàng bằng các section có thứ tự, thời gian và audience.
- Cấu hình hạng hội viên, quyền lợi và điều chỉnh điểm có lịch sử.
- Inbox CSKH: lọc, phân công, ưu tiên, trạng thái, phản hồi, ghi chú nội bộ.
- Cấu hình branding, bán hàng, loyalty, thông báo, SEO, analytics, mạng xã hội, tích hợp, bảo mật.
- Audit log cho thao tác quan trọng.

### 3.3. Tích hợp

- REST API v1 cho catalog và tạo đơn.
- VNPAY/MoMo qua Gateway contract.
- Database notification; cấu hình sẵn hướng mở rộng queue email, SMS, Zalo.
- Zalo OA, Messenger dưới dạng URL/liên kết cấu hình. Gửi tin chủ động cần API key thực tế.

## 4. Yêu cầu phi chức năng

| Nhóm | Yêu cầu |
|---|---|
| Bảo mật | CSRF, password hash, validation, RBAC, rate limit, HMAC, credential trong `.env` |
| Toàn vẹn | Database transaction, `lockForUpdate`, idempotency payment/loyalty |
| Hiệu năng | Index cho trạng thái, giá, đầu số, thời gian; eager loading; phân trang |
| UX | Responsive, CTA rõ, trạng thái dễ nhận biết, menu theo quyền, form báo lỗi |
| Bảo trì | Enum, Form Request, Action, Service, Notification, API Resource, test |
| Mở rộng | API versioning, Gateway contract, RBAC dữ liệu, CMS cấu hình |
| Tương thích | PHP 8.3+, SQLite, MySQL 8/MariaDB/XAMPP |

## 5. Use case

```mermaid
flowchart LR
    Guest[Khách vãng lai] --> Search[Tìm/lọc SIM]
    Guest --> Cart[Giỏ hàng]
    Guest --> Checkout[Đặt hàng]
    Guest --> Content[Tin tức/khuyến mại]
    Guest --> SupportCreate[Gửi yêu cầu hỗ trợ]

    Customer[Khách hàng] --> Orders[Xem đơn hàng]
    Customer --> Loyalty[Điểm và hạng VIP]
    Customer --> Notifications[Thông báo]
    Customer --> SupportChat[Hội thoại CSKH]

    Sales[Nhân viên bán hàng] --> OrderManage[Xử lý đơn]
    Warehouse[Nhân viên kho] --> Inventory[Quản lý SIM/kho]
    Marketing --> CMS[CMS/tin tức/khuyến mại]
    CS[CSKH] --> Inbox[Hộp thư hỗ trợ]
    Admin --> RBAC[Vai trò và quyền]
    Admin --> Settings[Cấu hình hệ thống]

    Checkout --> Payment[COD / tại cửa hàng / VNPAY / MoMo]
    Payment --> OrderManage
    OrderManage --> Loyalty
    OrderManage --> Notifications
```

### Luồng đặt hàng chính

1. Khách chọn SIM và thêm vào session cart.
2. Khách nhập địa chỉ, coupon, ghi chú và phương thức thanh toán.
3. Server validation; không tin giá từ client.
4. `CreateOrderAction` mở transaction và khóa SIM bằng `lockForUpdate()`.
5. Hệ thống kiểm tra availability, tính tiền, tạo order và snapshot `order_items`.
6. SIM chuyển `reserved`; tạo `inventory_transactions` loại `reserve`.
7. COD hoặc thanh toán tại cửa hàng hoàn thành bước đặt; VNPAY/MoMo tạo payment và URL.
8. Callback hợp lệ gọi `CompletePaymentAction`.
9. Payment chuyển `paid`, SIM chuyển `sold`, kho ghi `sale`.
10. Hệ thống gửi thông báo và `LoyaltyService` cộng điểm/nâng hạng đúng một lần.

### Luồng CSKH

1. Khách tạo conversation, hệ thống sinh UUID.
2. Nhân viên có quyền `support.view` nhìn thấy inbox.
3. Quản lý phân công người xử lý, mức ưu tiên và trạng thái.
4. Hai phía phản hồi; ghi chú nội bộ không hiển thị cho khách.
5. Tin nhắn mới tạo database notification cho đối tượng liên quan.

## 6. Kiến trúc hệ thống

```mermaid
flowchart TB
    Client[Browser / Mobile / API Client] --> Routes[web.php / api.php]
    Routes --> Middleware[Auth · Permission · CSRF · Throttle]
    Middleware --> Controllers[Web/Admin/API Controllers]
    Controllers --> Requests[Form Request Validation]
    Controllers --> Actions[CreateOrder · CompletePayment · UpdateOrderStatus]
    Controllers --> Services[Cart · Permission · Loyalty · Payment]
    Actions --> Models[Eloquent Models]
    Services --> Models
    Models --> DB[(SQLite / MySQL / MariaDB)]
    Services --> Gateways[VNPAY / MoMo]
    Controllers --> Views[Blade + Tailwind]
    Controllers --> Resources[JSON Resources]
    Models --> Notifications[Database Notifications]
```

### 6.1. MVC và lớp nghiệp vụ

- **Model:** mapping bảng, cast enum/json/datetime, relationship và query scope.
- **View:** Blade tách layout user/admin; component styling dùng chung.
- **Controller:** nhận request, authorize, gọi Action/Service, trả View/Redirect/JSON.
- **Form Request:** validation tập trung.
- **Action:** use case cần transaction và nhiều model.
- **Service:** nghiệp vụ dùng lại như cart, permission menu, loyalty, payment.
- **Notification:** định dạng và phân phối sự kiện tới người dùng.
- **Resource:** hợp đồng JSON ổn định, không trả trực tiếp model.

### 6.2. Nguyên tắc thiết kế

- Single Responsibility: controller không chứa quy trình thanh toán dài.
- Open/Closed: thêm cổng mới bằng triển khai `PaymentGateway`.
- Defense in depth: ẩn menu không thay thế kiểm tra middleware.
- Idempotency: callback payment và cộng điểm có thể được gọi lại an toàn.
- Server authority: giá, giảm giá, quyền và trạng thái được quyết định ở server.

## 7. Thiết kế cơ sở dữ liệu

### 7.1. ERD tổng thể

```mermaid
erDiagram
    USERS ||--o{ ADDRESSES : has
    USERS ||--o{ ORDERS : places
    USERS ||--o{ WAREHOUSES : manages
    USERS ||--o{ INVENTORY_TRANSACTIONS : performs
    USERS ||--o{ AUDIT_LOGS : creates
    USERS }o--o{ ROLES : role_user
    ROLES }o--o{ PERMISSIONS : permission_role

    CATEGORIES ||--o{ SIMS : classifies
    WAREHOUSES ||--o{ SIMS : stores
    WAREHOUSES ||--o{ INVENTORY_TRANSACTIONS : records
    SIMS ||--o{ INVENTORY_TRANSACTIONS : changes
    SIMS ||--o{ ORDER_ITEMS : snapshots

    COUPONS ||--o{ ORDERS : discounts
    ORDERS ||--|{ ORDER_ITEMS : contains
    ORDERS ||--o{ PAYMENTS : has

    USERS ||--o| CUSTOMER_MEMBERSHIPS : owns
    MEMBERSHIP_TIERS ||--o{ CUSTOMER_MEMBERSHIPS : classifies
    CUSTOMER_MEMBERSHIPS ||--o{ LOYALTY_TRANSACTIONS : records
    ORDERS ||--o{ LOYALTY_TRANSACTIONS : generates

    USERS ||--o{ POSTS : authors
    USERS ||--o{ SUPPORT_CONVERSATIONS : opens
    USERS ||--o{ SUPPORT_CONVERSATIONS : assigned
    SUPPORT_CONVERSATIONS ||--|{ SUPPORT_MESSAGES : contains
    USERS ||--o{ SUPPORT_MESSAGES : writes
    USERS ||--o| NOTIFICATION_PREFERENCES : configures
    USERS ||--o{ NOTIFICATIONS : receives
```

`PROMOTIONS`, `PAGE_SECTIONS` và `SETTINGS` là dữ liệu cấu hình/nội dung độc lập; liên kết đối tượng áp dụng qua `target_type`, `target_value`, `minimum_tier_slug` hoặc key cấu hình để CMS linh hoạt.

### 7.2. Danh mục bảng và khóa chính

| Bảng | PK/khóa duy nhất | Quan hệ và mục đích |
|---|---|---|
| `users` | `id`; unique `code`, `email`, `phone` | Khách hàng và nhân sự; liên kết đơn, kho, role, hội viên, CSKH |
| `roles` | `id`; unique `slug` | Vai trò động, có trạng thái active/system |
| `permissions` | `id`; unique `slug` | Quyền theo module/action |
| `role_user` | PK ghép `role_id,user_id` | Gán nhiều vai trò, lưu `assigned_by` |
| `permission_role` | PK ghép `permission_id,role_id` | Ma trận quyền |
| `categories` | `id`; unique `slug` | Danh mục SIM |
| `warehouses` | `id`; unique `code` | Điểm kho, FK `manager_id` |
| `sims` | `id`; unique `sku`, `phone_number`, `iccid` | Sản phẩm trung tâm, FK danh mục/kho |
| `inventory_transactions` | `id` | Sổ cái biến động kho, FK kho/SIM/người thao tác |
| `coupons` | `id`; unique `code` | Mã giảm giá, thời gian và giới hạn sử dụng |
| `addresses` | `id` | Sổ địa chỉ người dùng |
| `orders` | `id`; unique `uuid`, `order_code` | Snapshot khách nhận, tiền, trạng thái đơn/thanh toán |
| `order_items` | `id` | Snapshot SIM và giá tại thời điểm mua |
| `payments` | `id`; unique `request_id` | Provider, transaction, amount, payload, callback |
| `posts` | `id`; unique `slug` | Tin tức, tác giả, SEO, xuất bản |
| `promotions` | `id`; unique `slug` | Campaign, discount, mục tiêu, thời gian, tier |
| `page_sections` | `id` | Section CMS theo page/type/audience/thứ tự |
| `membership_tiers` | `id`; unique `slug`, `rank` | Điều kiện và quyền lợi từng hạng |
| `customer_memberships` | `id`; unique `user_id` | Điểm, doanh số, số đơn và hạng hiện tại |
| `loyalty_transactions` | `id` | Sổ điểm cộng/trừ, FK membership/user/order |
| `support_conversations` | `id`; unique `uuid` | Ticket, khách, nhân viên phụ trách, status/priority |
| `support_messages` | `id` | Tin nhắn, attachment, internal note, read time |
| `notification_preferences` | `id`; unique `user_id` | Kênh và nhóm thông báo người dùng chọn |
| `notifications` | UUID `id` | Laravel polymorphic database notifications |
| `settings` | `id`; unique `key` | Key-value theo nhóm, kiểu dữ liệu, public/private |
| `audit_logs` | `id` | Actor, action, subject, old/new values, IP, user-agent |

### 7.3. Quy tắc dữ liệu quan trọng

- Mỗi SIM có SKU, số điện thoại và ICCID duy nhất.
- `order_items` lưu snapshot để lịch sử không thay đổi khi SIM được chỉnh sửa.
- `inventory_transactions` là sổ cái, không dùng để thay thế trạng thái hiện tại trên `sims`.
- `role_user` và `permission_role` dùng FK cascade; role hệ thống được bảo vệ khỏi xóa tùy tiện.
- Xóa user tham chiếu lịch sử dùng `nullOnDelete` ở nơi phù hợp; dữ liệu nghiệp vụ cần bảo toàn.
- JSON dùng cho patterns, benefits, CMS content/settings, notification categories và metadata.
- Index ghép tối ưu truy vấn catalog, inbox, CMS active và lịch sử theo thời gian.

## 8. Thiết kế trạng thái

### 8.1. SIM

```mermaid
stateDiagram-v2
    [*] --> available
    available --> reserved: tạo đơn
    reserved --> sold: thanh toán/xác nhận bán
    reserved --> available: hủy/thanh toán lỗi/hết giữ chỗ
    available --> inactive: ngừng kinh doanh
    inactive --> available: kích hoạt lại
```

### 8.2. Đơn và thanh toán

- Đơn: `pending → confirmed → processing → shipping → completed`; có thể `cancelled` trước hoàn tất.
- Thanh toán: `pending → paid | failed | refunded`.
- Khi hủy đơn, SIM `reserved` trở lại `available` và tạo giao dịch kho `release`.
- Trạng thái thanh toán tách trạng thái giao hàng để tránh nhập nhằng.

### 8.3. Ticket CSKH

`open → pending → resolved → closed`; priority gồm `low`, `normal`, `high`, `urgent`.

## 9. Loyalty/VIP

- `LoyaltyService` tìm hoặc tạo membership khi cần.
- Điểm cơ sở tính theo cấu hình `points_per_10000`, nhân hệ số của tier.
- Chỉ đơn đã trả tiền/hoàn tất mới tăng `lifetime_spend`, `yearly_spend`, `total_orders`.
- Tier cao nhất thỏa đồng thời doanh số và số đơn được áp dụng.
- Giao dịch điểm lưu `balance_after`, description và metadata để đối soát.
- Khóa logic theo order/type ngăn cộng trùng khi callback lặp.
- Admin có thể cập nhật điều kiện/quyền lợi và điều chỉnh điểm thủ công có lịch sử.

## 10. Thông báo và CSKH

### 10.1. Sự kiện thông báo

- Đơn hàng mới: thông báo cho nhóm vận hành phù hợp.
- Trạng thái đơn thay đổi: thông báo cho khách.
- Tin nhắn hỗ trợ mới: thông báo cho khách hoặc nhân viên phụ trách.

Database notification hoạt động ngay trong demo. Preference hỗ trợ cờ `in_app`, `email`, `sms`, `zalo` và nhóm `orders`, `promotions`, `support`, `system`. Email/SMS/Zalo production cần mail server hoặc credential provider và nên chạy qua queue.

### 10.2. Kênh bên ngoài

Admin cấu hình URL Zalo OA, Facebook Page và Messenger. Website hiển thị nút liên hệ nhanh. Tích hợp gửi/nhận chủ động cần webhook, access token và sự chấp thuận của nhà cung cấp, không lưu secret trong database công khai.

## 11. Thiết kế thanh toán

`PaymentGateway` là contract chung; `PaymentManager` chọn `VnpayGateway` hoặc `MomoGateway`.

### VNPAY

- Payload phiên bản 2.1.0, số tiền nhân 100.
- Sắp xếp key và ký HMAC-SHA512.
- Loại trường chữ ký trước khi tính lại callback.
- Chỉ thành công khi chữ ký, response code, transaction status và amount hợp lệ.

### MoMo

- Request `captureWallet`.
- Raw signature đúng thứ tự giao thức, ký HMAC-SHA256.
- Callback xác minh độc lập trước khi cập nhật.

### An toàn callback

- Tìm payment bằng `request_id` unique và khóa bản ghi.
- So sánh chính xác số tiền và order.
- Callback idempotent: payment đã `paid` không xuất kho/cộng điểm lần hai.
- Payload gửi/nhận lưu để đối soát.

## 12. Thiết kế API

- Version URL `/api/v1`.
- JSON Resource tách response khỏi model.
- Form Request validation.
- Phân trang và rate limit.
- API website và API client dùng chung `CreateOrderAction`, không lặp nghiệp vụ.
- Catalog/create-order public có giới hạn tần suất; khi mở cho đối tác nên thêm Sanctum/token scope.

## 13. Thiết kế UI/UX

### Website khách hàng

- Màu đỏ thương hiệu, nền trắng/xám và typography rõ.
- Header sticky, điều hướng ngắn, badge giỏ hàng/thông báo.
- Số điện thoại là điểm nhấn lớn; pattern và giá dễ so sánh.
- Bộ lọc rõ trên desktop, xếp dọc trên mobile.
- Trang chủ dùng campaign, social proof, bộ sưu tập số đẹp, tin tức và ưu đãi để tăng chuyển đổi.
- Checkout giảm bước, tổng tiền luôn rõ, lỗi hiển thị gần trường nhập.

### Trang quản trị

- Sidebar được lọc theo permission.
- Dashboard ưu tiên KPI và công việc cần xử lý.
- Bảng có tìm kiếm, lọc, phân trang và badge trạng thái.
- Form theo nhóm nghiệp vụ; cấu hình chia tab/section.
- Responsive cho laptop/tablet; hành động nguy hiểm có xác nhận.

### CMS an toàn

Admin chỉnh title, subtitle, image, link, content, thời gian, audience và sort order. Hệ thống không cho nhập raw HTML tùy ý để hạn chế XSS và giữ consistency giao diện.

## 14. Bảo mật

- Hash mật khẩu và session authentication của Laravel.
- CSRF cho form web; callback ngoài được xử lý đúng route/phương thức.
- Validation email, điện thoại, enum, URL, số tiền.
- RBAC kiểm tra ở cả menu và middleware.
- Role bị tắt không còn cấp quyền.
- Rate limit login, checkout, support và API.
- Eloquent/Query Builder giảm SQL injection; Blade escape mặc định giảm XSS.
- Transaction và row lock ngăn bán trùng.
- Signed URL cho payment demo.
- Secret nằm trong `.env`; `.env`, `vendor`, `node_modules`, database local không commit.

## 15. Kiểm thử

Các nhóm test tự động:

- Catalog và API chỉ trả SIM hợp lệ.
- Checkout COD/payment tạo order/item và giữ SIM đúng.
- Chữ ký/callback VNPAY, MoMo và callback sai.
- Hủy đơn trả SIM về kho.
- RBAC theo permission, vai trò tùy chỉnh, role bị vô hiệu.
- Tin tức/khuyến mại public và quản trị.
- Notification tạo/đánh dấu đọc/preference.
- Loyalty cộng điểm, nâng hạng, chống xử lý trùng.
- CSKH ownership, phản hồi khách và admin.

Ngoài test, pipeline local chạy Pint, Vite build, route/view cache, Composer audit và npm audit.

## 16. Dữ liệu mẫu

- 18 user; 11 role; 28 permission.
- 30 số Viettel đầu 032–039, 086, 096–098 với pattern và giá thực tế minh họa.
- 5 danh mục; 3 kho tại TP.HCM, Hà Nội, Đà Nẵng.
- Gói SD90, V120B, 5G150; 2 coupon.
- Đơn hàng/thanh toán nhiều trạng thái.
- 4 bài viết, 3 campaign, 3 CMS section.
- 4 tier: Thành viên, Bạc, Vàng, VIP Kim cương.
- Membership, điểm, notification preference và hội thoại CSKH mẫu.

## 17. Triển khai XAMPP

MySQL/MariaDB của XAMPP tương thích. Tạo database `viettel_sim_store` trong phpMyAdmin, cấu hình `.env` với host `127.0.0.1`, port `3306`, user `root`, sau đó chạy `php artisan migrate:fresh --seed`. PHP chạy Laravel phải từ 8.3 trở lên.

## 18. Hướng phát triển

1. Laravel Sanctum cho API mobile/đối tác.
2. Queue worker cho email, SMS, Zalo và webhook.
3. Scheduler tự giải phóng SIM hết thời gian giữ.
4. eKYC, upload hồ sơ và luồng đăng ký chính chủ.
5. Meilisearch/Elasticsearch cho tìm số nâng cao.
6. Báo cáo lợi nhuận, funnel, kho, nhân viên, campaign.
7. Hoàn tiền và đối soát tự động.
8. Redis cache, object storage, CDN.
9. Websocket/realtime chat.
10. CI/CD, Docker image, HTTPS, monitoring và backup production.

## 19. Kết luận

Hệ thống tuân thủ MVC Laravel và xử lý đúng đặc thù “mỗi SIM là một sản phẩm duy nhất”. Cấu trúc Action/Service làm rõ nghiệp vụ; RBAC dữ liệu hỗ trợ nhiều vai trò; schema có khóa, quan hệ và index phù hợp; CMS, loyalty, thông báo và CSKH tạo trải nghiệm thương mại hoàn chỉnh. Bản demo chạy độc lập, đồng thời có điểm mở rộng rõ ràng để triển khai thực tế khi có credential và hạ tầng production.
