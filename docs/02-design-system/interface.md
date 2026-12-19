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

- Layout chung ở `app/common/layouts/admin`: sidebar cố định bên trái trên desktop (≥ 992px); trên mobile/tablet sidebar thành menu trượt (Bootstrap offcanvas) mở từ topbar. Menu khai báo một lần trong `navbar.php`.
- Style dùng chung trong `public/assets/css/admin.css` (nạp sau `brand.css`). View chỉ dùng các lớp có sẵn, không tự thêm `<style>` trừ khi thật cần và khi đó dùng token `--admin-*` / `--brand-*`:
  - Đầu trang: `.admin-page-header` (`.admin-page-title`, `.admin-page-subtitle`, `.admin-page-actions`); tab phụ: `.admin-tabs`.
  - Khối nội dung: `.admin-card` (`-header`, `-title`, `-body`, `-footer`); số tổng hợp: `.admin-stats` > `.admin-stat`; bộ lọc: `.admin-filters`; trạng thái: `.admin-badge--success|danger|warning|info|muted`.
  - Biểu mẫu: chia `.admin-card`, nút lưu trong `.admin-form-actions` (dính đáy màn hình trên mobile).
  - Bảng danh sách thêm `.table-stack` để tự chuyển thành dạng thẻ dưới 768px; `public/assets/js/admin.js` gắn nhãn cột cho từng ô. Ô tiêu đề dùng `.cell-title`, ô nút dùng `.cell-actions`, ô ẩn trên mobile dùng `.cell-hide-mobile`.
  - Tờ khai theo mẫu (Thuế GTGT) bọc trong `.admin-card.admin-document` để giữ dáng biểu mẫu và cuộn ngang trên mobile.
  - Input, select, nút và nút phân trang dùng chung biến `--admin-ctl-*`: cao 30px trên desktop, 38px và chữ 16px trên mobile. `-sm` không đổi kích cỡ trong admin; muốn đổi chiều cao thì sửa biến, không sửa từng trang.
  - Avatar thương hiệu `public/assets/image/mdsport-avatar.png` chỉ dùng làm favicon; sidebar, topbar và trang đăng nhập không hiển thị logo.
- Màn hình list/form gọi API từ JavaScript.
- Nhóm chính hiện có: bán hàng (đơn hàng, đơn online, khách hàng), kho hàng (sản phẩm, phiếu mua, nhà cung cấp, Đức An), báo cáo và thuế, e-learning, nhân sự (nhân viên, chấm công).

## Yêu cầu duy trì

- Escape dữ liệu người dùng trong view để giảm XSS.
- Hiển thị lỗi xác thực và lỗi kết nối rõ ràng.
- Không coi giao diện là kiểm soát bảo mật; endpoint vẫn phải kiểm tra quyền và dữ liệu.
- Xác minh desktop/mobile cho thay đổi layout và biểu mẫu.
