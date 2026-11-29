# Bảo mật

## Kiểm soát hiện có

- Session được tái tạo ID khi đăng nhập thành công.
- Password kiểm tra bằng `password_verify`.
- Middleware kiểm tra role `admin`.
- PDO dùng prepared statement/emulated prepares bị tắt.
- Checkout kiểm tra lại giá, trạng thái sản phẩm và tồn ở server.
- VietQR xác minh mã đơn bằng số điện thoại khách.

## Hạn chế quan trọng

- Chưa có tenant/chi nhánh hoặc RBAC cấp hành động.
- Một số route được đăng ký công khai hoặc không gắn middleware đầy đủ.
- Route e-invoice không auth.
- Có controller/job có thông tin tích hợp nhúng trong source; cần chuyển toàn bộ sang secret/env và xoay credential.
- Error handler trả file và line trong JSON 500, không phù hợp production.
- Một số tài nguyên CDN và cấu hình docker dùng credential mặc định.
- Chưa thấy CSRF token/Rate limit/header bảo mật thống nhất.

## Yêu cầu tối thiểu trước production

1. Secret ngoài source và xoay credential cũ.
2. Auth cho mọi route admin/job/download.
3. Ẩn chi tiết exception khỏi response production.
4. CSRF cho form/session, rate limit cho login và endpoint công khai.
5. Audit logging cho đơn, thanh toán, tồn, quyền và job.
6. Thiết lập HTTPS, backup, restore test và quyền database tối thiểu.
