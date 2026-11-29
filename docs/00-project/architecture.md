# Kiến trúc tổng thể

```text
Khách hàng/web hoặc mobile
        |
        v
app/modules/*/Routes
        |
        v
Controllers / Endpoints
        |
        +--> Views PHP
        +--> Repositories --> PDO MySQL --> stored procedures
        +--> Services (VietQR)
```

## Khởi động

`public/index.php`:

1. định nghĩa đường dẫn dự án;
2. đăng ký autoloader;
3. nạp biến môi trường;
4. chạy `App`;
5. nạp route của mọi `app/modules/*/Routes/*.php`;
6. gửi request qua middleware và controller/action.

## Ranh giới module

Mỗi module có thể chứa `Routes`, `Controllers`, `Endpoints`, `Repositories`, `Validators`, `Services` và `Views`. Không có dependency injection container, ORM, queue hoặc event bus.

## Dữ liệu

Kết nối MySQL được quản lý bởi `App\Core\Database`. Repository dùng prepared statement, transaction và `CALL` stored procedure. Schema được lưu rải rác trong script SQL, không có ORM migration hoàn chỉnh.
