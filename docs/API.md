# Tài liệu REST API v1

Base URL: `/api/v1`
Content type: `application/json`
Rate limit: middleware `throttle:api`; endpoint tạo đơn dùng thêm `throttle:checkout`.

## 1. Quy ước response

- Dữ liệu thành công được chuẩn hóa qua Laravel JSON Resource.
- Lỗi validation trả HTTP `422` và object `errors` theo từng trường.
- Số tiền là số nguyên VND, không dùng số thực ở client.
- Ngày giờ trả theo ISO-8601.

## 2. Danh mục

### `GET /categories`

Trả về danh mục đang hoạt động và số lượng SIM sẵn sàng bán.

```json
{
  "data": [
    {
      "id": 1,
      "name": "SIM số đẹp",
      "slug": "sim-so-dep",
      "description": "SIM phong thủy, số lặp và dãy số dễ nhớ.",
      "available_sims_count": 12
    }
  ]
}
```

## 3. Danh sách SIM

### `GET /sims`

| Tham số | Kiểu | Mô tả |
|---|---|---|
| `search` | string | Tìm trong số điện thoại |
| `prefix` | string | Đầu số, ví dụ `098` |
| `category` | string | Slug danh mục |
| `type` | enum | `prepaid`, `postpaid`, `data`, `esim` |
| `pattern` | string | Dạng số trong `number_patterns` |
| `min_price` | integer | Giá tối thiểu |
| `max_price` | integer | Giá tối đa |
| `sort` | enum | `latest`, `price_asc`, `price_desc`, `number_asc` |
| `per_page` | integer | Số phần tử/trang, giới hạn phía server |
| `page` | integer | Trang hiện tại |

Chỉ trả về SIM `is_active = true` và `status = available`.

```http
GET /api/v1/sims?search=6868&prefix=098&pattern=Lộc%20phát&sort=price_asc
Accept: application/json
```

Response gồm `data`, `links` và `meta` phân trang.

## 4. Chi tiết SIM

### `GET /sims/{phone_number}`

Route model binding sử dụng số điện thoại.

```http
GET /api/v1/sims/0981268686
Accept: application/json
```

Thông tin gồm danh mục, kho, giá, loại SIM, dạng số, gói cước, data, thoại, SMS, thời hạn cam kết và trạng thái.

## 5. Tạo đơn hàng

### `POST /orders`

```json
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
  "payment_method": "vnpay",
  "customer_note": "Giao giờ hành chính"
}
```

| Trường | Bắt buộc | Quy tắc chính |
|---|---|---|
| `sim_ids` | Có | Mảng ID, tối thiểu 1 phần tử, không trùng |
| `customer_name` | Có | Tên người nhận |
| `customer_email` | Có | Email hợp lệ |
| `customer_phone` | Có | Số điện thoại Việt Nam hợp lệ |
| `province`, `district`, `ward` | Có | Địa chỉ giao hàng |
| `address_line` | Có | Số nhà/đường |
| `coupon_code` | Không | Coupon còn hiệu lực |
| `payment_method` | Có | `cod`, `vnpay`, `momo` |
| `customer_note` | Không | Ghi chú đơn hàng |

Response thành công: HTTP `201 Created`.

```json
{
  "data": {
    "id": "uuid",
    "order_code": "VT261221...",
    "status": "pending",
    "payment_method": "vnpay",
    "payment_status": "pending",
    "subtotal": 1200000,
    "discount": 100000,
    "shipping_fee": 0,
    "total": 1100000,
    "customer": {},
    "items": []
  },
  "payment_url": "https://..."
}
```

- `cod` và `store` không có `payment_url`.
- `delivery_method=shipping` cho phép `cod`, `vnpay`, `momo`.
- `delivery_method=store_pickup` cho phép `store`, `vnpay`, `momo` và yêu cầu `pickup_warehouse_id`.
- Đơn có eSIM chỉ cho phép `vnpay` hoặc `momo`.
- Với `PAYMENT_DEMO_MODE=true`, `payment_url` là signed URL nội bộ tới màn hình mô phỏng.

## 6. Mã lỗi

| HTTP | Trường hợp |
|---:|---|
| `200` | Truy vấn/callback thành công |
| `201` | Tạo đơn thành công |
| `403` | Không có quyền với route nội bộ |
| `404` | Không tìm thấy tài nguyên |
| `422` | Dữ liệu không hợp lệ, coupon sai hoặc SIM không còn bán |
| `429` | Vượt rate limit |
| `500` | Lỗi hệ thống hoặc cấu hình cổng thanh toán |

## 7. Tính toàn vẹn khi đặt hàng

1. Mở database transaction.
2. Khóa các SIM bằng `lockForUpdate()`.
3. Kiểm tra SIM còn `available` và đang hoạt động.
4. Tính giá, coupon và phí vận chuyển ở máy chủ.
5. Tạo `orders` và snapshot SIM trong `order_items`.
6. Chuyển SIM sang `reserved` và ghi lịch sử kho.
7. Tạo payment nếu là VNPAY/MoMo; COD và thanh toán tại cửa hàng là phương thức ngoại tuyến.
8. Commit; nếu lỗi thì rollback toàn bộ.

Thiết kế này ngăn hai khách hàng mua cùng một SIM trong cùng thời điểm.

## 8. Callback thanh toán

| Provider | Return URL | IPN URL |
|---|---|---|
| VNPAY | `/payments/vnpay/return` | `/payments/vnpay/ipn` |
| MoMo | `/payments/momo/return` | `/payments/momo/ipn` |

Server kiểm tra chữ ký, số tiền, mã giao dịch và tính idempotent trước khi ghi nhận. Khóa bí mật chỉ đặt trong `.env`.

## 9. Mở rộng khuyến nghị

Khi triển khai app mobile/đối tác, nên bổ sung Laravel Sanctum và endpoint version hóa cho đăng nhập, tài khoản, đơn hàng, thông báo và ticket CSKH. API công khai hiện tại chủ ý giới hạn ở catalog và tạo đơn để giảm bề mặt tấn công.
