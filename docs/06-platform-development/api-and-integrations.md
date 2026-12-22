# API và tích hợp

## API web

Router tự viết chỉ đăng ký GET và POST. Endpoint nhận JSON hoặc dữ liệu request, trả JSON cho frontend; trang quản trị thường là shell view gọi API.

Quy ước hiện tại:

- CRUD thường dùng `/api/resource`, `/api/resource/show/{id}`, `/api/resource/update/{id}`, `/api/resource/delete/{id}`.
- Trạng thái và thanh toán mua/bán có endpoint POST riêng.
- Lỗi thường trả `{ success: false, message }` và mã HTTP từ `Response`.

## VietQR

Tích hợp chỉ tạo payload/QR chuyển khoản nội bộ; không gọi cổng thanh toán và không có webhook. Cấu hình:

- `PAYMENT_BANK_NAME`
- `PAYMENT_BANK_BIN`
- `PAYMENT_ACCOUNT_NUMBER`
- `PAYMENT_ACCOUNT_NAME`

## Gemini

Module `ai` gọi `generateContent` của Gemini API từ server, timeout 60 giây mỗi lần gọi, không tự thử lại. Một câu hỏi có thể gọi tối đa 5 lần khi AI cần tra dữ liệu. Cấu hình:

- `GEMINI_API_KEY`
- `GEMINI_MODEL` (tùy chọn)

## Nguồn dữ liệu bên ngoài

Job crawler gọi các website/nguồn Yonex, Lining và Đức An; e-invoice có endpoint tải file. Các integration này chưa có adapter chung, retry policy, secret vault hoặc job queue.

## Cấu hình mobile

`EXPO_PUBLIC_API_URL` trỏ tới backend. App và backend phải truy cập được nhau qua mạng emulator/LAN.
