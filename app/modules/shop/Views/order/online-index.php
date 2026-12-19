<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Đơn hàng online</h1>
        <p class="admin-page-subtitle">Quản lý đơn trực tuyến và đối soát chứng từ thanh toán.</p>
    </div>
    <div class="admin-page-actions">
        <a href="/admin/orders" class="btn btn-outline-secondary">Danh sách đơn hàng hiện có</a>
    </div>
</div>

<div class="alert alert-info" role="status">
    Dữ liệu và bộ lọc dưới đây là giao diện minh họa. Xác nhận thanh toán / cập nhật trạng thái chưa kết nối API.
</div>

<div class="admin-stats">
    <div class="admin-stat">
        <div class="admin-stat-label">Tổng đơn hôm nay</div>
        <div class="admin-stat-value">18</div>
    </div>
    <div class="admin-stat admin-stat--warning">
        <div class="admin-stat-label">Chờ thanh toán</div>
        <div class="admin-stat-value">6</div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-label">Chờ xác minh</div>
        <div class="admin-stat-value">4</div>
    </div>
    <div class="admin-stat admin-stat--success">
        <div class="admin-stat-label">Đã xác nhận</div>
        <div class="admin-stat-value">8</div>
    </div>
</div>

<section class="admin-card">
    <div class="admin-card-header">
        <form class="admin-filters w-100">
            <div class="admin-filter-wide">
                <label for="online-order-search" class="form-label">Tìm đơn hàng</label>
                <input id="online-order-search" class="form-control form-control-sm" type="search" placeholder="Mã đơn, tên hoặc số điện thoại">
            </div>
            <div>
                <label for="online-payment-filter" class="form-label">Thanh toán</label>
                <select id="online-payment-filter" class="form-select form-select-sm">
                    <option value="">Tất cả trạng thái</option>
                    <option>Chờ thanh toán</option>
                    <option>Chờ xác minh</option>
                    <option>Đã thanh toán</option>
                    <option>Cần kiểm tra lại</option>
                </select>
            </div>
            <div>
                <label for="online-order-filter" class="form-label">Đơn hàng</label>
                <select id="online-order-filter" class="form-select form-select-sm">
                    <option value="">Tất cả trạng thái</option>
                    <option>Chờ xác nhận</option>
                    <option>Đang xử lý</option>
                    <option>Hoàn tất</option>
                    <option>Đã hủy</option>
                </select>
            </div>
            <div class="admin-filter-full d-grid">
                <button class="btn btn-sm btn-primary" type="button" disabled>Lọc đơn hàng</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle table-stack">
            <thead>
                <tr>
                    <th scope="col">Mã đơn</th>
                    <th scope="col">Khách hàng</th>
                    <th scope="col">Điện thoại</th>
                    <th scope="col">Ngày tạo</th>
                    <th scope="col" class="text-end">Tổng tiền</th>
                    <th scope="col">Thanh toán</th>
                    <th scope="col">Trạng thái đơn</th>
                    <th scope="col" class="text-end">Chi tiết</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-semibold">#1024</td>
                    <td class="cell-title">Nguyễn Minh Anh</td>
                    <td>09xx xxx 124</td>
                    <td class="text-muted">12/11/2026 10:24</td>
                    <td class="text-end fw-semibold">4.690.000₫</td>
                    <td><span class="admin-badge admin-badge--info">Chờ xác minh</span></td>
                    <td><span class="admin-badge admin-badge--warning">Chờ xử lý</span></td>
                    <td class="cell-actions text-end"><a href="/admin/online-orders/1024" class="btn btn-sm btn-outline-secondary">Xem</a></td>
                </tr>
                <tr>
                    <td class="fw-semibold">#1023</td>
                    <td class="cell-title">Trần Hoàng Nam</td>
                    <td>09xx xxx 873</td>
                    <td class="text-muted">12/11/2026 09:48</td>
                    <td class="text-end fw-semibold">2.790.000₫</td>
                    <td><span class="admin-badge admin-badge--warning">Chờ thanh toán</span></td>
                    <td><span class="admin-badge admin-badge--muted">Chờ thanh toán</span></td>
                    <td class="cell-actions text-end"><a href="/admin/online-orders/1023" class="btn btn-sm btn-outline-secondary">Xem</a></td>
                </tr>
                <tr>
                    <td class="fw-semibold">#1022</td>
                    <td class="cell-title">Lê Ngọc Hà</td>
                    <td>09xx xxx 531</td>
                    <td class="text-muted">12/11/2026 09:05</td>
                    <td class="text-end fw-semibold">1.490.000₫</td>
                    <td><span class="admin-badge admin-badge--success">Đã thanh toán</span></td>
                    <td><span class="admin-badge admin-badge--info">Đang xử lý</span></td>
                    <td class="cell-actions text-end"><a href="/admin/online-orders/1022" class="btn btn-sm btn-outline-secondary">Xem</a></td>
                </tr>
                <tr>
                    <td class="fw-semibold">#1021</td>
                    <td class="cell-title">Phạm Quốc Bảo</td>
                    <td>09xx xxx 098</td>
                    <td class="text-muted">11/11/2026 18:31</td>
                    <td class="text-end fw-semibold">890.000₫</td>
                    <td><span class="admin-badge admin-badge--danger">Cần kiểm tra lại</span></td>
                    <td><span class="admin-badge admin-badge--warning">Chờ khách bổ sung</span></td>
                    <td class="cell-actions text-end"><a href="/admin/online-orders/1021" class="btn btn-sm btn-outline-secondary">Xem</a></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="admin-card-footer justify-content-center justify-content-md-end">
        <nav aria-label="Phân trang đơn hàng">
            <ul class="pagination pagination-sm mb-0">
                <li class="page-item disabled"><span class="page-link">Trước</span></li>
                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                <li class="page-item"><a class="page-link" href="/admin/online-orders?page=2">2</a></li>
                <li class="page-item"><a class="page-link" href="/admin/online-orders?page=2">Sau</a></li>
            </ul>
        </nav>
    </div>
</section>
