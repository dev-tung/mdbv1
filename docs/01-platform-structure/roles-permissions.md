# Xác thực và quyền

## Quyền hiện có

Hệ thống chỉ sử dụng session và vai trò `admin` trong luồng backend đã kiểm tra.

- `admin`: áp cho trang quản trị, API hoặc kiểm tra trong `Middleware::admin`.
- `admin_api`: tên middleware cho API; thực chất cũng yêu cầu role `admin`.
- `customer`: có nhánh middleware nhưng chưa thấy luồng tài khoản khách hoàn chỉnh.

## Đăng nhập

`AdminEndpoint` tra username, kiểm tra password bằng `password_verify`, tái tạo session ID và lưu user cùng role `admin`. Logout xóa session. Không có mật khẩu đặt lại, MFA, xác minh email hoặc phân quyền cấp hành động.

## Ranh giới cần lưu ý

- Một số route job được gọi bằng GET; hành động thay đổi dữ liệu không nên dùng GET dài hạn.
- `/job/einvoice/download-file` hiện không gắn auth.
- Route không có chỉ số tổ chức/chi nhánh hay lọc theo tenant.
- Việc đặt route được xem là công khai chỉ được coi là hợp lệ khi middleware và tài liệu API đồng nhất.
