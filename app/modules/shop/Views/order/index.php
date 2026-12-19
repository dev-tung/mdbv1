<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Đơn hàng</h1>
    <p class="admin-page-subtitle">Đơn bán tại cửa hàng, trạng thái xử lý và công nợ.</p>
  </div>
  <div class="admin-page-actions">
    <a href="/admin/orders/create" class="btn btn-primary">
      Thêm đơn hàng
    </a>
  </div>
</div>

<!-- SUMMARY -->
<div class="admin-stats">
  <div class="admin-stat">
    <div class="admin-stat-label">Tổng tiền</div>
    <div class="admin-stat-value" id="sum-total-amount">0</div>
  </div>

  <div class="admin-stat admin-stat--success">
    <div class="admin-stat-label">Đã thu</div>
    <div class="admin-stat-value" id="sum-paid-amount">0</div>
  </div>

  <div class="admin-stat admin-stat--danger">
    <div class="admin-stat-label">Còn nợ</div>
    <div class="admin-stat-value" id="sum-debt-amount">0</div>
  </div>
</div>

<div id="order-list-container" class="admin-card">
  <!-- FILTER -->
  <div class="admin-card-header">
    <div class="admin-filters w-100">
      <div class="admin-search admin-filter-wide">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input
          type="search"
          id="filter-customer"
          class="form-control form-control-sm"
          placeholder="Tìm khách hàng"
          aria-label="Tìm khách hàng"
        >
      </div>

      <input type="date" id="filter-date-from" class="form-control form-control-sm" aria-label="Từ ngày">

      <input type="date" id="filter-date-to" class="form-control form-control-sm" aria-label="Đến ngày">

      <select id="filter-payment" class="form-select form-select-sm admin-filter-full" aria-label="Thanh toán">
        <option value="">Thanh toán</option>
      </select>
    </div>
  </div>

  <!-- TABLE -->
  <div class="table-responsive">
    <table class="table align-middle table-stack">
      <thead>
        <tr>
          <th>#</th>
          <th>Khách hàng</th>
          <th class="text-end">Tổng tiền</th>
          <th class="text-end">Đã thu</th>
          <th class="text-end">Còn nợ</th>
          <th>Trạng thái</th>
          <th>Thanh toán</th>
          <th>Ngày tạo</th>
          <th class="text-end">Hành động</th>
        </tr>
      </thead>

      <tbody id="order-table-body">
        <tr>
          <td colspan="9" class="admin-empty">
            Đang tải dữ liệu...
          </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<template id="order-row-template">
  <tr>
    <td class="index text-muted cell-hide-mobile"></td>
    <td class="customer-name cell-title"></td>
    <td class="total-amount text-end fw-semibold cell-order-1"></td>
    <td class="paid-amount text-end cell-order-2"></td>
    <td class="debt-amount text-end cell-order-3"></td>
    <td class="cell-order-5">
      <select class="form-select form-select-sm status" aria-label="Trạng thái"></select>
    </td>
    <td class="cell-order-6">
      <select class="form-select form-select-sm payment" aria-label="Thanh toán"></select>
    </td>
    <td class="created-at text-muted cell-order-4"></td>
    <td class="cell-actions">
      <div class="admin-table-actions">
        <a class="btn btn-sm btn-outline-secondary edit-item">Sửa</a>
        <button type="button" class="btn btn-sm btn-outline-danger delete-item">
          Xóa
        </button>
      </div>
    </td>
  </tr>
</template>
