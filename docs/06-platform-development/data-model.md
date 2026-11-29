# Dữ liệu và database

## Cách truy cập

`Database` dùng PDO MySQL với prepared statement và giao dịch. Repository thường gọi:

- query SQL trực tiếp;
- `Database::call()` cho stored procedure;
- `Database::transaction()` cho nhiều thao tác phải đồng bộ.

## Các nhóm dữ liệu suy ra từ code/procedure

- Auth/users.
- Products, categories, brands, attributes và tồn/kho.
- Suppliers, purchases và purchase items.
- Customers, customer groups và thiết bị cầu lông.
- Orders, order items và trạng thái thanh toán.
- Employees và attendance.
- VAT/report data.

## Hiện trạng schema

Repository hiện không kèm schema đầy đủ. Thư mục `app/database/procedure` chứa procedure, còn `app/database/migrations` chỉ có migration `customer_equipment` được xác nhận.

Do không có dump/schema hoàn chỉnh trong repository, môi trường mới không thể được coi là tạo database đầy đủ chỉ bằng migration hiện tại. Cần xây bộ migration hoặc SQL bootstrap versioned trước khi dùng docs làm nguồn cài đặt độc lập.

## Quy tắc dự kiến khi thay đổi schema

- Viết migration có phiên bản, có thể kiểm tra trên database rỗng và database cũ.
- Cập nhật repository/validator và tài liệu cùng một lần.
- Không sửa procedure sản xuất trực tiếp qua route utility nếu chưa review và backup.
