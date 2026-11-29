# Hệ thống màu sắc xanh

## Định hướng

Manh Dung Sports dùng xanh dương làm màu thương hiệu chính, kết hợp xanh da trời để tạo cảm giác thể thao và hiện đại. Token dùng chung được định nghĩa trong `public/assets/css/brand.css` sau Bootstrap; thay đổi giao diện nên dùng token hoặc lớp dùng chung thay vì thêm màu riêng cho từng màn hình.

## Bảng màu thương hiệu

| Token | Giá trị | Vai trò |
|---|---|---|
| `--brand-blue-950` | `#102A56` | Nền và chữ trên nền sáng |
| `--brand-blue-900` | `#163A75` | Màu xanh đậm cho gradient |
| `--brand-blue-800` | `#1D4ED8` | Liên kết và điểm nhấn |
| `--brand-blue-700` | `#2563EB` | Màu chủ đạo, nút và trạng thái chọn |
| `--brand-blue-600` | `#3B82F6` | Viền và điểm nhấn phụ |
| `--brand-sky-500` | `#0EA5E9` | Xanh da trời trong gradient |
| `--brand-surface` | `#F3F8FF` | Nền xanh nhạt |

## Gradient dùng chung

- `--brand-gradient`: xanh đậm chuyển sang xanh dương và xanh da trời; dùng cho hero và nút chính.
- `--brand-gradient-hover`: gradient đậm hơn cho trạng thái tương tác.
- `--brand-gradient-soft`: nền trắng chuyển sang xanh nhạt cho thẻ sản phẩm.
- Header, footer và nền trang dùng các gradient nhẹ để tăng chiều sâu mà không giảm độ dễ đọc.

## Quy tắc sử dụng

- Dùng xanh cho hành động chính, liên kết, điều hướng đang chọn và giá sản phẩm.
- Giữ nền vùng biểu mẫu, bảng và nội dung dài sáng, ít tương phản trang trí.
- Chữ thường đạt tương phản tối thiểu 4,5:1; chữ lớn tối thiểu 3:1 theo WCAG AA.
- Kiểm tra trạng thái hover, focus, disabled, lỗi và thành công trên desktop lẫn mobile.
- Không truyền đạt ý nghĩa chỉ bằng màu; luôn kèm nhãn, văn bản hoặc biểu tượng.
