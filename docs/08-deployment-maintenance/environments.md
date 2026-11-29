# Môi trường và Docker

## Yêu cầu

- Docker và Docker Compose.
- Port 8000, 8080, 8081 và 3306 còn trống.

## Khởi động

```bash
docker compose up -d
```

Dịch vụ:

| Service | URL/cổng | Mục đích |
| --- | --- | --- |
| `php` | `http://localhost:8000` | Apache/PHP app |
| `mysql` | `3306` | MySQL 8, database `badminton` |
| `phpmyadmin` | `http://localhost:8080` | Quản trị database |
| `mobile` | `8081`/Expo | Expo dev server |

`composer_vendor` và `mobile_node_modules` là volume riêng. Source được bind mount vào container PHP.

## Cấu hình

Backend đọc `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_URL` và các biến `PAYMENT_*` từ môi trường. Mobile đọc `EXPO_PUBLIC_API_URL` và tùy chọn `EXPO_TOKEN`.

Không commit `.env` hoặc token. Credential trong `docker-compose.yml` phù hợp local demo, không phải cấu hình production.

## Database

Repository chưa chứa schema hoàn chỉnh. Hướng dẫn migration hiện có nằm ở `app/database/migrations/README.md`; migration bổ trợ thiết bị khách hàng được import thủ công qua phpMyAdmin. Trước khi khởi tạo môi trường mới, cần schema/procedure đầy đủ và dữ liệu seed tương ứng.
