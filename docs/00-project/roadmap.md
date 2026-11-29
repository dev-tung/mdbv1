# Định hướng phát triển

Tài liệu này là backlog kỹ thuật, không phải mô tả chức năng đã hoàn thành.

## Ưu tiên nền tảng

1. Đưa schema và dữ liệu khởi tạo hoàn chỉnh vào migration có kiểm soát phiên bản.
2. Tách secret cấu hình khỏi source và làm mất hiệu lực các thông tin nhạy cảm đã nhúng.
3. Bổ sung kiểm thử cho đơn mua, đơn bán, tồn kho, checkout và quyền truy cập.
4. Chuẩn hóa middleware cho toàn bộ route quản trị, đặc biệt job và trang upload/download.
5. Tài liệu hóa machine-readable status và invariant trong stored procedure.

## Nâng cấp sản phẩm

- Hoàn thiện xử lý xác nhận thanh toán và đối soát VietQR.
- Chuẩn hóa trạng thái đơn, hoàn/hủy, VAT và lịch sử thay đổi.
- Bổ sung đăng nhập khách hàng chỉ khi có nhu cầu thực tế.
- Hoàn thiện mobile theo các route được chứng minh là ổn định.

## Phân hệ tương lai

Court, Club, Academy, Tournament, Marketing, Finance, AI và BI chỉ nên được đặc tả chi tiết sau khi chốt nghiệp vụ và chủ sở hữu dữ liệu; hiện không có code module tương ứng.
