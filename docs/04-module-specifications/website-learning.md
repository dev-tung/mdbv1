# Học trực tuyến trên website

- Đường dẫn: `/hoc-truc-tuyen`. Khách có thể xem video không cần đăng nhập; cần tài khoản học để lưu hoặc bỏ đánh dấu hoàn thành.
- Database mới: chạy `app/database/migrations/20261129_website_learning.sql` rồi `app/database/migrations/20261129_website_learning_content.sql`. Không có nội dung ban đầu.
- Database đã có bảng `learning_lessons` với cột `youtube_id`: sao lưu rồi chạy một lần `app/database/migrations/20261130_website_learning_video_provider.sql` để chuyển dữ liệu video cũ sang cấu trúc mới. Không chạy migration này trên database mới.
- Database đã có đủ năm bảng `website_learning_*`: sao lưu rồi chạy một lần `app/database/migrations/20261129_rename_learning_tables.sql` trước khi chạy các file tạo bảng ở trên. Thực hiện trong thời gian bảo trì cùng lúc triển khai code mới vì code cũ dùng tên bảng cũ. Không chạy file đổi tên trên database mới; nếu chỉ có một phần bảng cũ hoặc đã có bảng tên mới, cần kiểm tra và xử lý trước để tránh mất dữ liệu.
- Trong admin, vào **Học trực tuyến** (`/admin/learning`) để thêm, sửa hoặc xóa lộ trình và bài học. Tạo lộ trình trước, sau đó thêm bài học và nhập link YouTube (video, Shorts, youtu.be) hoặc ID video 11 ký tự, hay link video TikTok (dạng `tiktok.com/@.../video/...` hoặc TikTok player). Số thứ tự nhỏ hơn được hiển thị trước.
- Khi sửa bài học, ID được giữ nguyên để bảo toàn tiến độ, kể cả khi chuyển sang lộ trình khác. Chỉ xóa được lộ trình không còn bài học và bài học chưa có học viên hoàn thành.
- Có thể thêm nội dung trực tiếp vào database nếu cần (ví dụ qua phpMyAdmin):

```sql
INSERT INTO learning_roadmaps (title, sort_order)
VALUES ('Lộ trình cơ bản', 1);
SET @roadmap_id = LAST_INSERT_ID();

INSERT INTO learning_lessons (id, roadmap_id, title, description, video_provider, video_id, sort_order)
VALUES ('basic-01', @roadmap_id, 'Bài học đầu tiên', 'Mô tả bài học', 'youtube', 'abcdefghijk', 1);
```

Với TikTok, đặt `video_provider` là `tiktok` và `video_id` là ID số trong đường dẫn video. `id` bài học chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới, tối đa 100 ký tự và phải duy nhất trên tất cả lộ trình. Giữ nguyên ID khi sửa tên, thứ tự hoặc video để không mất liên kết với tiến độ đã lưu; không dùng lại ID cho bài học khác. Các thao tác trực tiếp trong database không được bảo vệ bởi các quy tắc xóa của admin.

- Khách đăng ký bằng họ tên, số điện thoại Việt Nam và mật khẩu; tài khoản học tách biệt tài khoản admin. Số điện thoại được chuẩn hóa về dạng 0xxxxxxxxx. Nếu chưa có khách hàng cùng số, hệ thống tạo hồ sơ khách hàng; nếu đã có thì không tạo hoặc liên kết hồ sơ đó với tài khoản học.
- Các nút đăng nhập, đăng ký và đăng xuất tài khoản học nằm ở phía phải header website, kể cả trên màn hình nhỏ.
- Chưa xác minh số điện thoại và chưa hỗ trợ khôi phục mật khẩu. Tài khoản học không cấp quyền truy cập hồ sơ khách hàng hay các chức năng admin. Cần bổ sung xác minh số điện thoại và cơ chế khôi phục trước khi mở rộng quyền của tài khoản.
