# Học trực tuyến trên website

- Đường dẫn: `/hoc-truc-tuyen`. Khách có thể xem video không cần đăng nhập; cần tài khoản học để lưu hoặc bỏ đánh dấu hoàn thành.
- Database mới: chạy `app/database/migrations/20261129_website_learning.sql` rồi `app/database/migrations/20261129_website_learning_content.sql`. Không có nội dung ban đầu.
- Database đã có đủ năm bảng `website_learning_*`: sao lưu rồi chạy một lần `app/database/migrations/20261129_rename_learning_tables.sql` trước khi chạy các file tạo bảng ở trên. Thực hiện trong thời gian bảo trì cùng lúc triển khai code mới vì code cũ dùng tên bảng cũ. Không chạy file đổi tên trên database mới; nếu chỉ có một phần bảng cũ hoặc đã có bảng tên mới, cần kiểm tra và xử lý trước để tránh mất dữ liệu.
- Thêm lộ trình và bài học trực tiếp vào database (ví dụ qua phpMyAdmin):

```sql
INSERT INTO learning_roadmaps (title, sort_order)
VALUES ('Lộ trình cơ bản', 1);
SET @roadmap_id = LAST_INSERT_ID();

INSERT INTO learning_lessons (id, roadmap_id, title, description, youtube_id, sort_order)
VALUES ('basic-01', @roadmap_id, 'Bài học đầu tiên', 'Mô tả bài học', 'abcdefghijk', 1);
```

Thay `abcdefghijk` bằng ID 11 ký tự từ URL YouTube, không phải toàn bộ URL. `id` bài học chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới, tối đa 100 ký tự và phải duy nhất trên tất cả lộ trình. `sort_order` nhỏ hơn được hiển thị trước. Giữ nguyên ID khi sửa tên, thứ tự hoặc video để không mất liên kết với tiến độ đã lưu; không dùng lại ID cho bài học khác. Xóa lộ trình sẽ xóa các bài học thuộc lộ trình đó; tiến độ cũ vẫn được lưu.

- Khách đăng ký bằng họ tên, số điện thoại Việt Nam và mật khẩu; tài khoản học tách biệt tài khoản admin. Số điện thoại được chuẩn hóa về dạng 0xxxxxxxxx. Nếu chưa có khách hàng cùng số, hệ thống tạo hồ sơ khách hàng; nếu đã có thì không tạo hoặc liên kết hồ sơ đó với tài khoản học.
- Các nút đăng nhập, đăng ký và đăng xuất tài khoản học nằm ở phía phải header website, kể cả trên màn hình nhỏ.
- Chưa xác minh số điện thoại, chưa hỗ trợ khôi phục mật khẩu và chưa có quản trị nội dung. Tài khoản học không cấp quyền truy cập hồ sơ khách hàng hay các chức năng admin. Cần bổ sung xác minh số điện thoại và cơ chế khôi phục trước khi mở rộng quyền của tài khoản.
