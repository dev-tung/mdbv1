# Luồng người dùng

## Khách mua hàng

1. Xem trang chủ hoặc danh sách sản phẩm.
2. Lọc/tìm kiếm, mở chi tiết và chọn biến thể nếu có.
3. Lưu giỏ hàng trên `localStorage`.
4. Checkout với thông tin liên hệ, địa chỉ hoặc nhận tại cửa hàng.
5. Server kiểm tra sản phẩm, giá, tồn và tạo khách hàng/đơn `pending`, `unpaid`.
6. Khách xem đơn thành công, trang tra cứu hoặc tạo VietQR bằng mã đơn + số điện thoại.
7. Cửa hàng xác nhận nhận tiền và cập nhật trạng thái trong admin.

## Quản trị Shop

1. Đăng nhập tại `/admin/login`.
2. Quản lý catalog và nhà cung cấp.
3. Tạo đơn mua, cập nhật trạng thái/thanh toán.
4. Tạo đơn bán hoặc xử lý đơn online.
5. Xem báo cáo tồn kho, doanh thu, khách hàng hoặc thuế.

## CRM

Quản trị tạo/cập nhật khách hàng, nhóm khách hàng và lưu thông tin vợt, giày, lịch sử căng cước.

## HRM

Nhân viên đăng nhập quyền admin, gọi check-in/check-out. Backend lưu ID người dùng và IP, helper Wi-Fi tham gia kiểm tra điều kiện chấm công.
