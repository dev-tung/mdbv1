# Shop và back office

## Phạm vi đã có route

- Sản phẩm, danh mục, thương hiệu, nhà cung cấp và kho.
- Phiếu mua: list/show/create/update/delete, đổi trạng thái và cập nhật thanh toán.
- Đơn bán: list/show/create/update/delete, đổi trạng thái và cập nhật thanh toán.
- Đơn online: danh sách và chi tiết trong admin.
- Báo cáo tồn kho, doanh thu và khách hàng.
- Phụ lục thuế GTGT PL01.1, PL01.2 và PL02.0.

## Cách thực thi

Controller thường chỉ render shell view. Endpoint nhận JSON/form, gọi validator/repository. Repository gọi SQL hoặc stored procedure như `sp_product_*`, `sp_purchase_*`, `sp_order_*`, `sp_report_*`.

## Dữ liệu đơn

Validator yêu cầu:

- mua: supplier, warehouse và ít nhất một item có `product_id`, số lượng dương, giá mua không âm;
- bán: customer và ít nhất một item có `product_id`, số lượng dương, giá bán không âm;
- item có thể mang `is_gift`.

Repository dùng tiền, VAT, tổng tiền, đã trả/công nợ và metadata theo payload. Trạng thái mặc định của đơn online là `pending/unpaid`.

## Điểm phải xác minh trong database

Các invariant sau phụ thuộc procedure/schema, không được mô tả là đã bảo đảm chỉ từ PHP:

- chuyển trạng thái được phép;
- thời điểm trừ/cộng tồn;
- nhận hàng/phiếu bán một phần;
- hoàn/hủy và điều chỉnh thanh toán;
- phép tính VAT và khóa giao dịch đồng thời.
