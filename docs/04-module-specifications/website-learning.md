# Học trực tuyến trên website

- Đường dẫn: `/hoc-truc-tuyen`. Khách có thể xem video không cần đăng nhập; cần tài khoản học để lưu hoặc bỏ đánh dấu hoàn thành.
- Chạy migration `app/database/migrations/20261129_website_learning.sql` trước khi sử dụng tài khoản và tiến độ. Không có nội dung ban đầu.
- Khai báo lộ trình trong `app/modules/website/learning.php`, ví dụ:

```php
return [
    [
        'title' => 'Lộ trình cơ bản',
        'lessons' => [
            [
                'id' => 'basic-01',
                'title' => 'Bài học đầu tiên',
                'description' => 'Mô tả bài học',
                'youtube_id' => 'abcdefghijk',
            ],
        ],
    ],
];
```

`youtube_id` là ID 11 ký tự từ URL YouTube, không phải toàn bộ URL. `id` bài học chỉ gồm chữ, số, dấu gạch ngang hoặc gạch dưới, tối đa 100 ký tự và phải duy nhất trên tất cả lộ trình. Giữ nguyên ID khi sửa tên, thứ tự hoặc video để không mất liên kết với tiến độ đã lưu; không dùng lại ID cho bài học khác.

- Khách đăng ký bằng họ tên, số điện thoại Việt Nam và mật khẩu; tài khoản học tách biệt tài khoản admin. Số điện thoại được chuẩn hóa về dạng 0xxxxxxxxx. Nếu chưa có khách hàng cùng số, hệ thống tạo hồ sơ khách hàng; nếu đã có thì không tạo hoặc liên kết hồ sơ đó với tài khoản học.
- Chưa xác minh số điện thoại, chưa hỗ trợ khôi phục mật khẩu và chưa có quản trị nội dung. Tài khoản học không cấp quyền truy cập hồ sơ khách hàng hay các chức năng admin. Cần bổ sung xác minh số điện thoại và cơ chế khôi phục trước khi mở rộng quyền của tài khoản.
