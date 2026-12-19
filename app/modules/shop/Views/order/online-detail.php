<nav aria-label="breadcrumb">
    <ol class="breadcrumb small mb-2">
        <li class="breadcrumb-item"><a href="/admin/online-orders">Đơn hàng online</a></li>
        <li class="breadcrumb-item active" aria-current="page">Chi tiết #<?= htmlspecialchars((string) $id) ?></li>
    </ol>
</nav>

<div class="admin-page-header">
    <div>
        <h1 class="admin-page-title">Đơn hàng #<?= htmlspecialchars((string) $id) ?></h1>
        <p class="admin-page-subtitle">Tạo lúc 12/11/2026 10:24 · Kênh bán: Website</p>
    </div>
    <div class="admin-page-actions">
        <a href="/admin/online-orders" class="btn btn-outline-secondary">Quay lại danh sách</a>
    </div>
</div>

<div class="alert alert-info" role="status">
    Đây là dữ liệu mẫu để duyệt giao diện. Không có thao tác xác nhận / từ chối thanh toán nào được thực hiện.
</div>

<div class="row g-3">
    <div class="col-12 col-xl-7">
        <section class="admin-card">
            <div class="admin-card-header"><h2 class="admin-card-title">Thông tin khách hàng</h2></div>
            <div class="admin-card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted fw-semibold">Họ tên</dt><dd class="col-sm-8">Nguyễn Minh Anh</dd>
                    <dt class="col-sm-4 text-muted fw-semibold">Số điện thoại</dt><dd class="col-sm-8">0900 000 124</dd>
                    <dt class="col-sm-4 text-muted fw-semibold">Email</dt><dd class="col-sm-8">minhanh@example.com</dd>
                    <dt class="col-sm-4 text-muted fw-semibold">Địa chỉ giao hàng</dt><dd class="col-sm-8">123 Nguyễn Trãi, Thanh Xuân, Hà Nội</dd>
                    <dt class="col-sm-4 text-muted fw-semibold">Phương thức nhận</dt><dd class="col-sm-8">Giao hàng tận nơi</dd>
                    <dt class="col-sm-4 text-muted fw-semibold">Ghi chú</dt><dd class="col-sm-8 mb-0">Gọi trước khi giao hàng.</dd>
                </dl>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-header"><h2 class="admin-card-title">Sản phẩm trong đơn</h2></div>
            <div class="table-responsive">
                <table class="table align-middle table-stack">
                    <thead><tr><th>Sản phẩm</th><th>Phiên bản</th><th class="text-end">SL</th><th class="text-end">Đơn giá</th><th class="text-end">Thành tiền</th></tr></thead>
                    <tbody>
                        <tr>
                            <td class="cell-title">Vợt cầu lông NANOFLARE 700 PRO</td>
                            <td>4U / G5</td>
                            <td class="text-end">1</td>
                            <td class="text-end">4.690.000₫</td>
                            <td class="text-end fw-semibold">4.690.000₫</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="admin-card-footer">
                <dl class="row w-100 mb-0 small">
                    <dt class="col-7 col-sm-9 text-sm-end text-muted fw-semibold">Tạm tính</dt><dd class="col-5 col-sm-3 text-end mb-1">4.690.000₫</dd>
                    <dt class="col-7 col-sm-9 text-sm-end text-muted fw-semibold">Phí giao hàng</dt><dd class="col-5 col-sm-3 text-end mb-1">0₫ (mẫu)</dd>
                    <dt class="col-7 col-sm-9 text-sm-end">Tổng thanh toán</dt><dd class="col-5 col-sm-3 text-end fw-bold text-danger mb-0">4.690.000₫</dd>
                </dl>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-header"><h2 class="admin-card-title">Trạng thái đơn hàng</h2></div>
            <div class="admin-card-body">
                <label for="order-status" class="form-label">Cập nhật trạng thái</label>
                <select id="order-status" class="form-select mb-3" disabled>
                    <option>Chờ thanh toán</option>
                    <option selected>Chờ xác minh</option>
                    <option>Đã thanh toán</option>
                    <option>Đang xử lý</option>
                    <option>Hoàn tất</option>
                    <option>Đã hủy</option>
                </select>
                <button type="button" class="btn btn-primary" disabled>Lưu trạng thái</button>
                <span class="form-text d-block mt-2">Điều khiển được bật sau khi API cập nhật trạng thái sẵn sàng.</span>
            </div>
        </section>
    </div>

    <div class="col-12 col-xl-5">
        <section class="admin-card">
            <div class="admin-card-header">
                <h2 class="admin-card-title">Xác minh thanh toán</h2>
                <span class="admin-badge admin-badge--info">Chờ xác minh</span>
            </div>
            <div class="admin-card-body">
                <p class="mb-1"><span class="text-muted">Số tiền dự kiến:</span> <strong>4.690.000₫</strong></p>
                <p><span class="text-muted">Nội dung chuyển khoản:</span> <strong>MDB-<?= htmlspecialchars((string) $id) ?></strong></p>
                <h3 class="h6 fw-bold">Ảnh chứng từ khách gửi</h3>
                <img
                    src="/assets/image/no-image.svg"
                    class="img-fluid rounded border mb-3"
                    alt="Vị trí ảnh chứng từ thanh toán"
                >
                <p class="small text-muted">Chưa kết nối ảnh chứng từ thật. Admin cần đối chiếu giao dịch ngân hàng trước khi xác nhận.</p>
                <label for="payment-rejection-reason" class="form-label">Lý do từ chối / yêu cầu bổ sung</label>
                <textarea id="payment-rejection-reason" class="form-control mb-3" rows="3" placeholder="Nhập lý do rõ ràng để thông báo khách hàng" disabled></textarea>
                <div class="d-grid gap-2 d-sm-flex">
                    <button type="button" class="btn btn-primary flex-fill" disabled>Xác nhận đã nhận tiền</button>
                    <button type="button" class="btn btn-outline-danger flex-fill" disabled>Từ chối chứng từ</button>
                </div>
                <p class="form-text mt-2 mb-0">Các thao tác xác minh chưa được nối backend và đang khóa để tránh ghi nhận thanh toán giả.</p>
            </div>
        </section>

        <section class="admin-card">
            <div class="admin-card-header"><h2 class="admin-card-title">Thông tin chuyển khoản</h2></div>
            <div class="admin-card-body">
                <dl class="row mb-0">
                    <dt class="col-5 text-muted fw-semibold">Ngân hàng</dt><dd class="col-7">Chờ cấu hình</dd>
                    <dt class="col-5 text-muted fw-semibold">Số tài khoản</dt><dd class="col-7">Chưa cấu hình</dd>
                    <dt class="col-5 text-muted fw-semibold">Mã tham chiếu</dt><dd class="col-7 mb-0">MDB-<?= htmlspecialchars((string) $id) ?></dd>
                </dl>
            </div>
        </section>
    </div>
</div>
