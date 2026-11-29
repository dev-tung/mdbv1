# Tổng quan dự án

## Sản phẩm hiện có

Manh Dung Sports là ứng dụng quản lý và bán hàng cầu lông, gồm:

- website bán hàng cho khách;
- khu vực quản trị cho sản phẩm, danh mục, thương hiệu, nhà cung cấp, kho, đơn mua, đơn bán, khách hàng, nhân viên và chấm công;
- báo cáo tồn kho, doanh thu, khách hàng và thuế GTGT;
- các job lấy dữ liệu sản phẩm từ nhà cung cấp, nhập dữ liệu và tạo stored procedure;
- ứng dụng mobile Expo để đăng nhập quản trị, duyệt sản phẩm và quản lý khách hàng.

## Công nghệ thực tế

- PHP 8.3 chạy trên Apache.
- Router, autoload, view, session và middleware tự viết; không sử dụng Laravel.
- PDO MySQL, câu lệnh SQL và stored procedure.
- View PHP phía server, Bootstrap 5 và JavaScript thuần.
- React Native/Expo cho mobile.
- Docker Compose cho PHP, MySQL, phpMyAdmin và Expo.

## Phạm vi triển khai

Code backend hiện tập trung vào Shop, CRM, HRM và Website. Court, Club, Academy, Tournament, Marketing, Finance, AI và BI độc lập chưa có module triển khai.

## Giới hạn kiến trúc hiện tại

- Một cơ sở dữ liệu và một quyền quản trị `admin`; chưa có đa tổ chức/chi nhánh.
- Database schema hoàn chỉnh không được lưu trong repository. Code phụ thuộc stored procedure và một migration bổ trợ.
- Nhiều giao diện quản trị là shell HTML gọi API bằng JavaScript.
- Chưa có hệ thống kiểm thử PHP tự động được xác nhận trong repository.
