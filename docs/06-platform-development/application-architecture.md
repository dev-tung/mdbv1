# Kiến trúc ứng dụng

## Stack

- PHP 8.3, Apache mod_rewrite.
- Composer package `bacon/bacon-qr-code`.
- MySQL 8 qua PDO.
- View PHP; Bootstrap 5; JavaScript thuần.
- Expo/React Native/TypeScript cho mobile.

## Luồng request

1. Apache chuyển request tới entrypoint `public/index.php`.
2. `Autoload` ánh xạ namespace `App\...` sang module.
3. `App` nạp helper và toàn bộ route.
4. `Router` khớp URI GET/POST, suy ra module view, gọi middleware.
5. Controller render view hoặc endpoint trả JSON.
6. Repository dùng `Database` để chạy prepared statement/stored procedure.

## Cấu trúc lớp

- `core`: kỹ thuật dùng chung.
- `common`: helper/layout.
- `modules`: chức năng theo miền.
- `database/procedure`: định nghĩa procedure riêng.
- `database/migrations`: migration bổ trợ hiện có.
- `mobile`: client Expo độc lập.

## Khác Laravel

Không có Artisan, Eloquent, service provider, Blade, Laravel middleware, Laravel queue hoặc migration framework. Tài liệu và lệnh vận hành phải dùng tên file/lớp thực tế của dự án.
