# Tài liệu dự án MDB

Bộ tài liệu này mô tả **code đang có trong kho lưu trữ**, không phải đặc tả một hệ thống tương lai. Ngày đối chiếu: 29/11/2026.

## Bắt đầu

- [Mục lục](INDEX.md)
- [Tổng quan và phạm vi](00-project/overview.md)
- [Kiến trúc ứng dụng](06-platform-development/application-architecture.md)
- [Chạy dự án bằng Docker](08-deployment-maintenance/environments.md)

## Quy ước trạng thái

- **Đã triển khai:** có route, controller/endpoint, view hoặc repository trong code.
- **Thiếu xác minh:** hành vi phụ thuộc stored procedure hoặc schema chưa được kiểm tra đầy đủ từ repository.
- **Chưa triển khai:** chỉ là định hướng hoặc chưa có module/code tương ứng.

Khi một chức năng thay đổi, cần cập nhật đồng thời route, tài liệu nghiệp vụ và checklist kiểm thử liên quan.
