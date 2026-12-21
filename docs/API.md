# Tài liệu REST API v1

Base URL: `/api/v1`  
Định dạng dữ liệu: `application/json`

## 1. Danh mục

### `GET /categories`

Trả về các danh mục đang hoạt động và số lượng SIM sẵn sàng bán.

## 2. Danh sách SIM

### `GET /sims`

| Tham số | Kiểu | Ý nghĩa |
|---|---|---|
| `search` | string | Tìm trong số điện thoại |
| `prefix` | string | Đầu số Viettel, ví dụ `098` |
| `category` | string | Slug danh mục |
| `type` | enum | `prepaid`, `postpaid`, `data`, `esim` |
| `pattern` | string | Dạng số trong `number_patterns` |
| `min_price` | integer | Giá tối thiểu |
| `max_price` | integer | Giá tối đa |
| `sort` | enum | `latest`, `price_asc`, `price_desc`, `number_asc` |
| `per_page` | integer | Số phần tử mỗi trang |

Chỉ trả về SIM `is_active = true` và `status = available`.

## 3. Chi tiết SIM

### `GET /sims/{phone_number}`

```http
GET /api/v1/sims/0981268686
```

## 4. Tạo đơn hàng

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

`payment_method` nhận `cod`, `vnpay` hoặc `momo`.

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

## 5. Mã lỗi chính

| HTTP status | Trường hợp |
|---|---|
| `200` | Truy vấn thành công |
| `201` | Tạo đơn thành công |
| `404` | Không tìm thấy tài nguyên |
| `422` | Dữ liệu không hợp lệ hoặc SIM không còn sẵn sàng |
| `429` | Vượt quá rate limit |
| `500` | Lỗi hệ thống/cấu hình cổng thanh toán |

## 6. Nguyên tắc nghiệp vụ đặt hàng

1. Khóa các bản ghi SIM bằng `lockForUpdate`.
2. Kiểm tra tất cả SIM còn ở trạng thái `available`.
3. Tính tổng tiền, coupon và phí giao hàng trên máy chủ.
4. Tạo đơn và snapshot thông tin SIM trong `order_items`.
5. Chuyển SIM sang `reserved`.
6. Tạo payment nếu không phải COD.
7. Commit toàn bộ trong một database transaction.

Nhờ vậy hai khách hàng không thể mua cùng một SIM trong cùng thời điểm.
