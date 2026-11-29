# Yêu cầu và trạng thái chức năng

| Nhóm chức năng | Trạng thái | Phạm vi hiện có |
| --- | --- | --- |
| Catalog | Đã triển khai | Sản phẩm, danh mục, thương hiệu, nhà cung cấp, kho |
| Mua hàng | Đã triển khai, cần xác minh DB | Tạo/sửa/xóa phiếu mua, trạng thái, thanh toán |
| Bán hàng | Đã triển khai, cần xác minh DB | Tạo/sửa/xóa đơn, trạng thái, thanh toán, đơn online |
| Website | Đã triển khai | Duyệt, tìm kiếm, giỏ hàng, checkout, tra cứu đơn, VietQR |
| CRM | Đã triển khai một phần | Khách hàng, nhóm khách hàng, hồ sơ vợt/giày/căng cước |
| HRM | Đã triển khai một phần | Nhân viên và check-in/check-out |
| Báo cáo | Đã triển khai qua procedure | Tồn kho, doanh thu, khách mua, thuế GTGT |
| Job | Đã triển khai | Crawl/import Yonex, Lining, Đức An; tạo procedure |
| Mobile | Đã triển khai một phần | Client Expo kết nối API quản trị và sản phẩm |
| Court/Club/Academy/Tournament | Chưa triển khai | Không có module code tương ứng |
| Marketing/Finance/AI | Chưa triển khai | Không có module code tương ứng |

## Quy tắc bắt buộc đang thể hiện trong code

- Các endpoint quản trị thường yêu cầu session có vai trò `admin`.
- Giá và tồn kho đơn online được đọc lại ở server; client không được quyết định giá bán.
- Checkout online tạo khách hàng và đơn `pending/unpaid`.
- VietQR chỉ tạo mã chuyển khoản. Việc đối soát và cập nhật thanh toán hiện do quản trị viên xác nhận.
- Check-in/check-out gắn `user_id` và IP; middleware chấm công còn kiểm tra Wi-Fi qua helper.
- CRUD nghiệp vụ được thực hiện qua repository gọi SQL/stored procedure.

## Chưa đủ căn cứ trong repository

- Schema đầy đủ và ràng buộc của tất cả bảng.
- Ma trận chuyển trạng thái và quy tắc cộng/trừ tồn trong từng stored procedure ngoài các file hiện có.
- Backup/restore, CI/CD, logging tập trung và test tự động.
