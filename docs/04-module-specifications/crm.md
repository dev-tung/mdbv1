# CRM

## Đã triển khai

- Danh sách, xem, tạo, sửa, xóa khách hàng.
- Danh sách và tạo nhóm khách hàng.
- Trang form và list quản trị.
- API quản trị dùng middleware `admin_api`.
- Lưu vợt, giày và lịch sử căng cước trong cấu trúc thiết bị khách hàng.

## Kiểm tra dữ liệu

Customer validator kiểm tra:

- tên bắt buộc;
- điện thoại theo tập ký tự cho số điện thoại Việt Nam/quốc tế đơn giản;
- email hợp lệ;
- tối đa 50 vợt và 50 đôi giày;
- tối đa 100 lần căng cước/vợt;
- giới hạn độ dài trường và định dạng ngày `YYYY-MM-DD`.

Migration `app/database/migrations/20261121_customer_equipment.sql` tạo bảng `customer_equipment`, nhập dữ liệu legacy khi có và bỏ các bảng cũ.

## Chưa triển khai

Không có quản lý tương tác, nhiệm vụ chăm sóc, pipeline, gộp bản ghi, lịch sử đồng ý marketing, suppression list hoặc gửi email/SMS.
