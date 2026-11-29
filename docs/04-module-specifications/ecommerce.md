# Website bán hàng

## Màu sắc thương hiệu

Website bán hàng dùng hệ thống xanh dương và gradient trong [hệ thống màu sắc](../02-design-system/color-system.md). Gradient được dùng cho hero, nút và điểm nhấn; vùng sản phẩm, giỏ hàng và checkout giữ nền sáng để giá, số lượng và thông báo luôn dễ đọc. Trang sản phẩm và giỏ hàng không hiển thị số tồn kho; hệ thống vẫn kiểm tra tồn kho phía server khi đặt hàng.

## Đã triển khai

- Trang chủ, catalog, danh mục, tìm kiếm, sale và chi tiết sản phẩm.
- Giỏ hàng browser.
- Checkout giao hàng hoặc nhận tại cửa hàng.
- Trang thành công, trạng thái đơn và thanh toán.
- Trang dịch vụ, công ty, affiliate, tuyển dụng và chính sách.

## Tạo đơn online

Endpoint `POST /api/online-orders`:

1. kiểm tra tối đa 30 item và kiểu dữ liệu;
2. yêu cầu điện thoại; yêu cầu địa chỉ khi giao hàng;
3. gộp số lượng theo sản phẩm;
4. tra sản phẩm/tồn/giá từ database;
5. chấp nhận sản phẩm `active`, giá hợp lệ và đủ tồn;
6. áp sale price khi nhỏ hơn giá gốc;
7. tạo hoặc lưu customer;
8. tạo đơn `pending/unpaid`, VAT 0.

Giá, tồn và trạng thái sản phẩm được lấy lại ở server; client không thể tự đặt tổng tiền.

## Thanh toán VietQR

Khách cung cấp mã đơn và số điện thoại trùng hồ sơ khách. Service tạo SVG VietQR từ biến môi trường tài khoản ngân hàng, số tiền còn nợ và nội dung `MDB-{orderId}`.

Không có webhook hoặc đối soát giao dịch tự động. Giao diện xác nhận chuyển khoản vẫn cần quản trị viên kiểm tra và cập nhật thủ công. Đăng nhập/đăng ký khách chưa được nối thành luồng bán hàng bắt buộc.
