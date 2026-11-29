# Giao diện

## Stack giao diện

View PHP phía server dùng layout chung và Bootstrap 5. JavaScript chia theo module trong `public/assets/js`; một số thư viện được tải qua CDN.

Màu xanh dương và các gradient thương hiệu được quy định trong [hệ thống màu sắc](color-system.md).

## Storefront

- Header gradient xanh nhạt, menu, tìm kiếm và giỏ hàng.
- Trang chủ dùng hero gradient xanh dương, danh mục và nội dung giới thiệu.
- Footer nhiều cột cho thông tin công ty, hỗ trợ và chính sách.
- Giỏ hàng lưu ở browser; dữ liệu đơn được kiểm tra lại phía server.

## Admin

- Navbar cố định phía trên, nhóm menu dropdown.
- Màn hình list/form gọi API từ JavaScript.
- Nhóm chính hiện có: sản phẩm, nhà cung cấp, mua hàng, khách hàng, đơn hàng, báo cáo, thuế và chấm công.

## Yêu cầu duy trì

- Escape dữ liệu người dùng trong view để giảm XSS.
- Hiển thị lỗi xác thực và lỗi kết nối rõ ràng.
- Không coi giao diện là kiểm soát bảo mật; endpoint vẫn phải kiểm tra quyền và dữ liệu.
- Xác minh desktop/mobile cho thay đổi layout và biểu mẫu.
