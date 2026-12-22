# Trợ lý AI

## Đã triển khai

- Trang chat cho quản trị tại `/admin/ai/chat`, dùng Gemini.
- Lưu lịch sử theo từng tài khoản; mỗi người chỉ xem và xóa được cuộc trò chuyện của mình.
- Mỗi lần gửi kèm tối đa 20 tin nhắn gần nhất làm ngữ cảnh.
- Tin nhắn chỉ được lưu khi Gemini trả lời thành công.
- AI tự tra dữ liệu cửa hàng khi cần, chỉ đọc.
- Ô chat tư vấn cho khách ở mọi trang website, tách riêng khỏi chat quản trị.

## Dữ liệu AI của quản trị tra được

Khai báo trong `Services/ShopToolService.php`. `Repositories/ShopDataRepository.php` không viết SQL riêng mà gọi repository của module `shop`, tức các procedure `sp_customer_list`, `sp_product_list`, `sp_report_inventory`, `sp_report_revenue`, `sp_order_list`, `sp_order_show`, `sp_category_list`, `sp_brand_list`. Đổi các procedure này sẽ ảnh hưởng cả trợ lý AI.

- `count_customers`: tổng số khách, số khách mới trong khoảng ngày. Khách không có ngày tạo được báo riêng.
- `get_inventory_summary`: số sản phẩm, tổng tồn và tiền tồn kho theo danh mục. Tiền tồn là tổng `total_import_amount` của `sp_report_inventory`, giống trang báo cáo tồn; số món chưa có giá nhập được báo riêng.
- `search_products`: tìm theo tên, danh mục, thương hiệu, giá, tình trạng còn hàng; trả tối đa 20 sản phẩm.
- `get_sales_report`: doanh thu, số đơn, số lượng bán trong khoảng ngày (tối đa 5 năm), chia theo ngày, tháng hoặc sản phẩm. Giống trang báo cáo doanh thu, số liệu gồm cả đơn `pending`; phần này được báo riêng.
- `search_orders`: tìm đơn theo ngày, trạng thái, thanh toán; trả tổng tiền, đã trả, còn nợ và tối đa 20 đơn.
- `get_debt_summary`: tổng tiền khách còn nợ, tính trên mọi đơn kể cả đơn ghi `paid`.
- `get_order`: chi tiết một đơn theo mã.

Tồn kho là tổng số lượng của mọi lô trong `sp_report_inventory`; cột `stock` của `sp_product_list` chỉ tính một lô. Giá website là giá khuyến mãi nếu thấp hơn giá gốc; giá tại quầy là `selling_price` của các lô còn hàng.

Các procedure trên trả cả giá nhập và thông tin cá nhân của khách. `ShopDataRepository` chỉ lấy ra các trường cần dùng vì kết quả được gửi tới Google; không chuyển nguyên kết quả procedure cho AI. Tiền tồn kho chỉ gửi dạng tổng toàn cửa hàng và theo danh mục, không gửi giá nhập từng sản phẩm. Đơn hàng không kèm tên khách, mô tả và ghi chú; báo cáo doanh thu không kèm giá vốn và lợi nhuận.

## Chat của khách trên website

Nút "Tư vấn" nằm cạnh nút gọi và Zalo, chỉ hiện khi đã đặt `GEMINI_API_KEY`. Giao diện ở `Views/customer-chat/widget.php`, được nạp trong footer của website.

AI của khách dùng `Services/CustomerToolService.php` với đúng ba công cụ, không dùng được công cụ của quản trị:

- `search_products`: tên, danh mục, thương hiệu, giá website, giá gốc, còn hay hết hàng và link của sản phẩm `active` có ảnh.
- `get_product`: thêm thông số của một sản phẩm.
- `get_store_page`: nội dung trang liên hệ, bảng giá căng cước, bảo hành, vận chuyển, đổi trả. Đọc thẳng từ view trong `app/modules/website/Views/pages`, nên sửa trang là AI nói theo.

`Repositories/CatalogRepository.php` gọi `sp_product_list` và `sp_product_show`, bỏ số tồn và lô nhập trước khi trả kết quả. AI chỉ biết còn hay hết hàng (`in_stock`), giống nhãn trên trang sản phẩm, và không nhận được số lượng tồn, giá nhập, giá tại quầy, doanh thu, đơn hàng và thông tin khách, nên không thể tiết lộ dù bị hỏi vòng. Khi khách hỏi số lượng, size hoặc màu còn lại, AI mời gọi hoặc nhắn Zalo. Không thêm vào hai lớp này dữ liệu chưa công khai trên website.

- Lịch sử tối đa 20 tin nhắn, chỉ nằm trong session, không lưu database và không xem lại được ở trang quản trị.
- Mỗi tin nhắn tối đa 500 ký tự. Mỗi IP gửi tối đa 20 tin trong 15 phút, cả website tối đa 1000 tin mỗi ngày; đếm trong bảng `ai_chat_attempts`. Nếu đặt website sau proxy hoặc CDN, cần cấu hình để `REMOTE_ADDR` là IP thật của khách, nếu không mọi khách dùng chung một giới hạn.
- Khách chỉ thấy thông báo chung khi có lỗi; chi tiết nằm trong error log của PHP.

## API

Chat của khách là công khai:

- `GET /api/ai/customer-chat`: tin nhắn trong session hiện tại.
- `POST /api/ai/customer-chat`: `message`.

Các API còn lại yêu cầu quyền `admin_api`.

- `POST /api/ai/chat`: `message` (tối đa 4000 ký tự), `conversation_id` (bỏ trống để tạo mới).
- `GET /api/ai/conversations`: 50 cuộc trò chuyện gần nhất.
- `GET /api/ai/conversations/show/{id}`
- `POST /api/ai/conversations/delete/{id}`

## Cài đặt

1. Chạy migration `20261222_ai_chat.sql`.
2. Đặt `GEMINI_API_KEY` trong `.env`. Có thể đổi model bằng `GEMINI_MODEL`, mặc định `gemini-3.5-flash-lite`.

Nên dùng key thuộc dự án Google đã bật thanh toán. Với gói miễn phí, [điều khoản Gemini API](https://aistudio.google.com/docs/terms) cho phép Google dùng nội dung gửi lên để cải thiện sản phẩm, có thể có người đọc, và yêu cầu không gửi thông tin mật. Gói miễn phí của model mặc định giới hạn 15 lần gọi mỗi phút; một câu hỏi thường tốn 2 lần. Chat của khách và của quản trị dùng chung hạn mức này.

Các giới hạn và system prompt nằm trong `app/modules/ai/Config/AIConfig.php`. Lỗi từ Gemini được ghi vào error log của PHP.

## Chưa triển khai

AI của quản trị chưa tra được lợi nhuận, giá nhập từng sản phẩm, khách của từng đơn và thông tin từng khách. Chưa có streaming, giới hạn số lượt gửi cho quản trị và trang xem lại chat của khách. Nội dung chat được gửi tới Google, không nhập mật khẩu hoặc dữ liệu cá nhân của khách.
