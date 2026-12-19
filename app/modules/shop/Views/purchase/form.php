<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title"><?= $id ? 'Sửa phiếu nhập hàng' : 'Thêm phiếu nhập hàng' ?></h1>
    <p class="admin-page-subtitle">Chọn nhà cung cấp, kho nhập và các sản phẩm cần nhập.</p>
  </div>
  <div class="admin-page-actions">
    <a href="<?= route('/admin/purchases') ?>" class="btn btn-outline-secondary">Quay lại</a>
  </div>
</div>

<form id="purchase-form" novalidate>
  <input type="hidden" id="purchase_id" value="<?= $id ?>">

  <!-- INFO -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Thông tin phiếu</h2>
    </div>
    <div class="admin-card-body">
      <div class="row g-3">
        <!-- Supplier -->
        <div class="col-md-6 col-xl-4 position-relative">
          <label class="form-label" for="supplier_search">Nhà cung cấp</label>
          <input type="text" id="supplier_search" class="form-control" placeholder="Tìm nhà cung cấp..." autocomplete="off">
          <input type="hidden" id="supplier_id">
          <div id="supplier_suggestions" class="list-group position-absolute d-none"></div>
        </div>
        <!-- Warehouse -->
        <div class="col-md-6 col-xl-4">
          <label class="form-label" for="warehouse_id">Kho nhập</label>
          <select id="warehouse_id" class="form-select"></select>
        </div>
        <!-- Status -->
        <div class="col-md-6 col-xl-4">
          <label class="form-label" for="status">Trạng thái</label>
          <select id="status" class="form-select"></select>
        </div>
        <!-- Description -->
        <div class="col-md-6 col-xl-12">
          <label class="form-label" for="description">Mô tả</label>
          <input type="text" id="description" class="form-control" placeholder="Nhập mô tả phiếu nhập">
        </div>
        <!-- VAT -->
        <div class="col-sm-4">
          <label class="form-label" for="vat_rate">VAT (%)</label>
          <input type="number" id="vat_rate" class="form-control" min="0" max="100" inputmode="decimal">
        </div>
        <!-- Payment -->
        <div class="col-sm-4">
          <label class="form-label" for="payment">Thanh toán</label>
          <select id="payment" class="form-select"></select>
        </div>
        <!-- Paid -->
        <div class="col-sm-4 d-none" id="paid_amount_wrapper">
          <label class="form-label" for="paid_amount">Đã thanh toán</label>
          <input type="number" id="paid_amount" class="form-control" min="0" inputmode="numeric">
        </div>
      </div>
    </div>
  </div>

  <!-- PRODUCTS -->
  <div class="admin-card mb-0">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Sản phẩm</h2>
      <div class="position-relative w-100">
        <input type="text" id="product_search" class="form-control" placeholder="Tìm và thêm sản phẩm..." autocomplete="off" aria-label="Tìm sản phẩm">
        <div id="product_suggestions" class="list-group position-absolute d-none"></div>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table align-middle table-stack">
        <thead>
          <tr>
            <th>Tên</th>
            <th style="min-width: 90px">SL</th>
            <th style="min-width: 130px">Giá nhập</th>
            <th style="min-width: 130px">Giá bán</th>
            <th class="text-end">Thành tiền</th>
            <th class="text-end">VAT</th>
            <th class="text-end">Tổng sau VAT</th>
            <th></th>
          </tr>
        </thead>
        <tbody id="selected_products"></tbody>
      </table>
    </div>

    <div class="admin-card-footer">
      <div class="admin-stats w-100 mb-0">
        <div>
          <div class="admin-stat-label">Tạm tính</div>
          <div class="admin-stat-value"><span id="subtotal_amount">0</span> ₫</div>
        </div>
        <div>
          <div class="admin-stat-label">VAT</div>
          <div class="admin-stat-value"><span id="vat_amount">0</span> ₫</div>
        </div>
        <div class="admin-stat--success">
          <div class="admin-stat-label">Tổng tiền</div>
          <div class="admin-stat-value"><span id="total_amount">0</span> ₫</div>
        </div>
        <div class="admin-stat--danger">
          <div class="admin-stat-label">Còn nợ</div>
          <div class="admin-stat-value"><span id="debt_amount">0</span> ₫</div>
        </div>
      </div>
    </div>
  </div>

  <div class="admin-form-actions">
    <a href="<?= route('/admin/purchases') ?>" class="btn btn-outline-secondary">Hủy</a>
    <button type="submit" class="btn btn-primary">Lưu phiếu nhập</button>
  </div>
</form>

<template id="purchase-item-template">
  <tr>
    <td class="product-name cell-title"></td>
    <td>
      <input type="number" class="form-control form-control-sm quantity" min="1" inputmode="numeric" aria-label="Số lượng">
    </td>
    <td>
      <input type="number" class="form-control form-control-sm purchase-price" min="0" inputmode="numeric" aria-label="Giá nhập">
    </td>
    <td>
      <input type="number" class="form-control form-control-sm selling-price" min="0" inputmode="numeric" aria-label="Giá bán">
    </td>
    <td class="subtotal_amount text-end"></td>
    <td class="vat_amount text-end"></td>
    <td class="total_amount text-end fw-semibold"></td>
    <td class="cell-actions text-end">
      <button type="button" class="btn btn-sm btn-outline-danger remove-item"> Xóa </button>
    </td>
  </tr>
</template>
