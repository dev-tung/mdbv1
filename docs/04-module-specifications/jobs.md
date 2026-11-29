# Job tích hợp và nhập liệu

## Endpoint job hiện có

- Crawl và nhập sản phẩm Yonex, Lining, Đức An.
- Xem danh sách sản phẩm Đức An: matched/unmatched và cập nhật ánh xạ.
- Tạo lại stored procedure.
- Tải file e-invoice.

## Đặc điểm vận hành

Các job là HTTP GET kích hoạt trực tiếp controller, không phải background worker hoặc queue. Phần lớn yêu cầu `admin`; route e-invoice hiện không gắn middleware.

Crawler có thể gọi website bên ngoài, xử lý HTML và ghi/import database. Kết quả cần được kiểm tra trong log và dữ liệu đích; tài liệu không giả định idempotency hay retry.

## Rủi ro cần xử lý

- Không dùng GET cho thao tác ghi khi mở rộng.
- Không nhúng credential/API token trong controller.
- Bảo vệ route download, import và đồng bộ bằng xác thực.
- Thêm timeout, giới hạn chạy, khóa đồng thời và log kết quả.
