# Kiểm thử và nghiệm thu

Repository chưa xác nhận có bộ test PHP tự động hoàn chỉnh. Phạm vi dưới đây là kiểm thử tối thiểu phải chạy cho thay đổi backend hoặc UI.

## Critical path

- Đăng nhập đúng/sai và logout.
- API quản trị từ session guest bị từ chối.
- CRUD sản phẩm, khách hàng và nhà cung cấp.
- Mua hàng: validator, trạng thái, thanh toán, rollback khi lỗi.
- Bán hàng: sản phẩm/tồn/giá, trạng thái, thanh toán, rollback.
- Checkout online: hết hàng, sản phẩm inactive, item trùng, giá thay đổi, pickup/delivery.
- VietQR: cấu hình đủ/thiếu, công nợ <= 0, số điện thoại không khớp.
- Chấm công: Wi-Fi, check-in lặp và check-out.
- Job: lỗi nguồn ngoài, dữ liệu trùng và chạy đồng thời.

## Kiểm thử frontend

- Desktop và mobile.
- Phím/touch, form và thông báo lỗi.
- XSS từ tên khách/sản phẩm/ghi chú được escape.
- Giỏ hàng stale và thay đổi tồn/giá sau khi mở trang.

## Nghiệm thu release

Chỉ ghi “đã triển khai” khi route, quyền, dữ liệu, UI và rollback được kiểm tra. Các quy tắc nằm trong stored procedure cần test trực tiếp trên database được tạo từ schema chuẩn, không chỉ kiểm tra PHP validator.
