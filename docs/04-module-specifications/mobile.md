# Mobile

## Trạng thái

`mobile/` là ứng dụng Expo/React Native riêng. Compose có service chạy Expo trên port 8081 và mặc định backend Android emulator là `http://10.0.2.2:8000`.

## Phạm vi mô tả trong mobile README

- Đăng nhập bằng tài khoản admin.
- Duyệt sản phẩm qua `GET /api/products`.
- Quản lý khách hàng qua các API yêu cầu quản trị.
- Lưu phiên bằng Expo SecureStore.

## Chạy

```bash
docker compose up -d
docker compose logs -f mobile
```

Với điện thoại thật, cấu hình `EXPO_PUBLIC_API_URL` sang IP LAN của máy chạy backend. Backend và app cần cùng mạng. iOS/Expo Go có thể cần token Expo; token chỉ để ở biến môi trường cục bộ.

## Giới hạn

Mobile chưa được chứng minh là luồng commerce đầy đủ và phụ thuộc session API backend. Khi thêm tính năng phải đối chiếu trực tiếp route và source trong `mobile/src`.
