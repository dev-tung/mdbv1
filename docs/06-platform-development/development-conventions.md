# Quy ước phát triển

## Thêm route

- Đặt route trong module tương ứng.
- Chọn GET cho đọc và POST cho hành động thay đổi.
- Gắn middleware `admin` hoặc `admin_api` cho thao tác cần quyền.
- Định nghĩa controller/endpoint, validator, repository rõ ràng.

## Xử lý dữ liệu

- Validate phía server, không tin dữ liệu từ browser/mobile.
- Dùng prepared statement/PDO; tránh ghép input vào SQL.
- Với giao dịch nhiều bước, dùng `Database::transaction()`.
- Không để controller tự xử lý việc database chi tiết khi đã có repository phù hợp.

## View/API

- Escape nội dung trong view.
- Trả thông báo và mã HTTP nhất quán.
- Khi sửa route, cập nhật JavaScript và docs module.
- Không dùng menu hoặc nút ẩn như kiểm soát truy cập.

## Job/integration

- Không lưu token, mật khẩu hay tài khoản dịch vụ trong source.
- Thêm timeout, idempotency, log và giới hạn chạy cho crawler/import.
- Tránh kích hoạt tác vụ thay đổi dữ liệu bằng GET.
