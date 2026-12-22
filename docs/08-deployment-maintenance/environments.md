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
| `mobile` | `8081`/Expo | Expo dev server, chỉ chạy khi bật profile: `docker compose --profile mobile up -d` (cần thư mục `mobile/`) |

`composer_vendor` và `mobile_node_modules` là volume riêng. Source được bind mount vào container PHP.

## Cấu hình

Backend đọc `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `APP_URL` và các biến `PAYMENT_*`, `GEMINI_*` từ môi trường. Mobile đọc `EXPO_PUBLIC_API_URL` và tùy chọn `EXPO_TOKEN`.

Không commit `.env` hoặc token. Credential trong `docker-compose.yml` phù hợp local demo, không phải cấu hình production.

## Database

Lần đầu khởi tạo volume `mysql_data`, `docker/mysql/init/01-seed.sh` import `jsglguudhosting_mdb.sql` vào database `badminton` rồi tạo toàn bộ procedure trong `app/database/procedure`. MySQL chạy với `sql_mode` giống MariaDB production (không có `ONLY_FULL_GROUP_BY`).

Script chỉ chạy khi volume trống. Để import lại từ đầu (xóa dữ liệu local):

```bash
docker compose down -v
docker compose up -d
```

Chỉ cập nhật procedure trên database đang chạy: đăng nhập admin rồi mở `/job/procedure`. Dump đã chứa các bảng của migration trong `app/database/migrations`, không cần chạy lại, trừ `20261222_ai_chat.sql` phải import thủ công.
