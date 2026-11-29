# Vận hành và xử lý sự cố

## Kiểm tra dịch vụ

```bash
docker compose ps
docker compose logs -f php
docker compose logs -f mysql
docker compose logs -f mobile
```

## Database

- Backup volume `mysql_data` hoặc dùng `mysqldump`.
- Thử restore vào database tạm trước mỗi quy trình phát hành quan trọng.
- Backup trước khi đổi stored procedure hoặc chạy migration data.
- Route tạo procedure là utility quản trị, không thay thế quy trình migration/version control.

## Phát hành

1. Chạy kiểm tra PHP syntax/typecheck/lint mobile phù hợp thay đổi.
2. Áp dụng migration sau khi backup.
3. Cập nhật procedure theo phiên bản đã review.
4. Kiểm tra login, catalog, checkout, admin Shop và chấm công.
5. Giữ bản backup/schema cũ để rollback có kiểm soát.

## Sự cố thường gặp

- **500 database:** kiểm tra DB env, MySQL health, schema/procedure và log PHP.
- **QR lỗi:** kiểm tra `PAYMENT_*` và Composer vendor.
- **Mobile không gọi được API:** kiểm tra IP LAN/emulator và `EXPO_PUBLIC_API_URL`.
- **Job thất bại:** kiểm tra network nguồn ngoài, timeout, quyền ghi và dữ liệu trùng.
- **Stale source trong container:** kiểm tra bind mount và khởi động lại service tương ứng.
