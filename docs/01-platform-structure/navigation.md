# Route công khai và quản trị

## Website công khai

- `/`, `/product`, `/product/{slug}`, `/category/{slug}`, `/search`, `/sale`
- `/cart`, `/checkout`, `/checkout/success`, `/payment`, `/order/status`
- `/string`, `/affiliate`, `/career`, `/contact`
- `/warranty-policy`, `/shipping-policy`, `/return-policy`
- `POST /api/online-orders`, `POST /api/online-orders/payment-qr`

## Quản trị

- `/admin/login`, `/admin/logout`
- Sản phẩm, danh mục, thương hiệu, nhà cung cấp, mua, đơn, đơn online
- Báo cáo doanh thu/tồn kho/khách hàng
- Thuế GTGT
- Khách hàng
- Nhân viên và chấm công
- Trợ lý AI: `/admin/ai/chat`

## API

- Public: `GET /api/products`, `GET /api/categories`, `GET /api/brands`
- Admin: API CRUD khách hàng, sản phẩm, danh mục, thương hiệu, nhà cung cấp, kho, mua, bán, nhân viên, chấm công và báo cáo.
- Đa số thao tác ghi dùng `POST`, kể cả update/delete; router chỉ hỗ trợ GET và POST.

## Lưu ý

Một số trang như danh sách sản phẩm, nhà cung cấp và nhân viên không gắn middleware trực tiếp ở route. Không được suy ra quyền truy cập từ menu; khi bổ sung kiểm soát truy cập cần kiểm tra route và endpoint tương ứng.
