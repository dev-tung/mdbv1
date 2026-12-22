# Bản đồ module hiện có

| Module | Trách nhiệm hiện tại |
| --- | --- |
| `auth` | Đăng nhập/đăng xuất quản trị; session |
| `website` | Trang công khai, storefront, checkout, VietQR |
| `shop` | Catalog, nhà cung cấp, kho, mua/bán, đơn online, thuế và báo cáo |
| `crm` | Khách hàng, nhóm khách hàng, thiết bị cầu lông |
| `hrm` | Nhân viên và chấm công |
| `ai` | Trợ lý chat cho quản trị và ô tư vấn khách trên website, dùng Gemini |
| `job` | Crawler/importer và utility vận hành qua HTTP GET |
| `mobile` | Ứng dụng Expo riêng, gọi API backend |

## Hạt nhân dùng chung

`app/core` chứa router, request/response, auth/session, middleware, view, database, repository và autoload. `app/common` chứa layout và helper dùng chung. `public` chứa entrypoint và asset.

## Không có trong code

Không có thư mục module cho Court, Club, Academy, Tournament, Marketing, Finance hoặc BI. Không có khái niệm `organization_id`, tenant hay branch trong lớp route hiện tại.
