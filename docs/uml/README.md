# Bộ sơ đồ PlantUML – Viettel SIM Store

Bộ tài liệu này được xây dựng theo mã nguồn và migrations thực tế của dự án Laravel.

## Danh sách sơ đồ

| File | Nội dung | Khổ trang đề xuất |
|---|---|---|
| `01-mvc-architecture.puml` | Kiến trúc MVC và luồng xử lý Laravel | A4 ngang |
| `02-usecase-overview.puml` | Use Case tổng quát toàn hệ thống | A3 dọc |
| `03-usecase-customer-shopping.puml` | Use Case tìm SIM, giỏ hàng, đặt hàng, thanh toán | A4 dọc |
| `04-usecase-customer-account-support.puml` | Use Case tài khoản, thành viên, thông báo, hỗ trợ | A4 dọc |
| `05-usecase-admin-operations.puml` | Use Case điều hành bán hàng, kho và báo cáo | A4 dọc |
| `06-usecase-admin-governance.puml` | Use Case phân quyền, nội dung và CSKH | A4 dọc |
| `07-bfd-overview.puml` | BFD tổng quát | A3 ngang |
| `08-bfd-storefront.puml` | BFD khối bán hàng và khách hàng | A4 ngang |
| `09-bfd-administration.puml` | BFD khối quản trị | A3 ngang |
| `10-erd-overview.puml` | ERD tổng quát, chỉ giữ thực thể và quan hệ | A3 dọc |
| `11-erd-sales-inventory.puml` | ERD bán hàng, sản phẩm, kho, thanh toán | A3 ngang |
| `12-erd-iam-cms.puml` | ERD tài khoản, phân quyền, CMS, thông báo | A3 dọc |
| `13-erd-loyalty-support.puml` | ERD thành viên thân thiết và hỗ trợ | A4 ngang |

Đặc tả chi tiết từng bảng nằm tại `../database-specification.md`.

## Cách sinh ảnh

Mỗi file là một sơ đồ độc lập, có thể dán trực tiếp vào PlantUML Server hoặc extension PlantUML của VS Code.

Để sinh SVG bằng PlantUML CLI:

```bash
java -jar plantuml.jar -charset UTF-8 -tsvg docs/uml/*.puml
```

Để sinh PNG:

```bash
java -jar plantuml.jar -charset UTF-8 -tpng docs/uml/*.puml
```

Nên dùng **SVG** khi đưa vào Word/PDF vì chữ và đường nối không bị vỡ khi phóng lớn.

## Quy ước

- `PK`: khóa chính.
- `FK`: khóa ngoại.
- `UK`: ràng buộc duy nhất.
- `NN`: không được để trống.
- Quan hệ nét đứt trong ERD biểu diễn quan hệ đa hình hoặc quan hệ logic không có khóa ngoại vật lý.
- Các sơ đồ lớn đã được tách theo miền nghiệp vụ để bảo đảm dễ đọc khi đưa vào báo cáo.
