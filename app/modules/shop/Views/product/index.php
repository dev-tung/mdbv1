<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Sản phẩm</h1>
    <p class="admin-page-subtitle">Tổng <strong id="sum-total-product">0</strong> sản phẩm</p>
  </div>
  <div class="admin-page-actions">
    <a href="<?= route('/admin/products/create') ?>" class="btn btn-primary"> Thêm sản phẩm </a>
  </div>
</div>

<div class="admin-card">
  <div class="admin-card-header">
    <div class="admin-filters w-100">
      <div class="admin-search admin-filter-wide">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input type="search" id="filter-keyword" class="form-control form-control-sm" placeholder="Tìm sản phẩm" aria-label="Tìm sản phẩm">
      </div>
      <input type="date" id="filter-date-from" class="form-control form-control-sm" aria-label="Từ ngày">
      <input type="date" id="filter-date-to" class="form-control form-control-sm" aria-label="Đến ngày">
      <select id="filter-status" class="form-select form-select-sm" aria-label="Trạng thái">
        <option value=""> Trạng thái </option>
        <option value="active"> Đang bán </option>
        <option value="inactive"> Ngừng bán </option>
      </select>
      <select id="filter-category" class="form-select form-select-sm" aria-label="Danh mục">
        <option value=""> Danh mục </option>
      </select>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table align-middle table-stack">
      <thead>
        <tr>
          <th>#</th>
          <th> Ảnh </th>
          <th> Sản phẩm </th>
          <th> Danh mục </th>
          <th class="text-end"> Giá gốc </th>
          <th class="text-end"> Giá bán </th>
          <th> Trạng thái </th>
          <th> Ngày tạo </th>
          <th class="text-end"> Hành động </th>
        </tr>
      </thead>
      <tbody id="product-table-body">
        <tr>
          <td colspan="9" class="admin-empty"> Đang tải dữ liệu... </td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<!-- ROW TEMPLATE -->
<template id="product-row-template">
  <tr data-id="">
    <td class="index text-muted cell-hide-mobile"></td>
    <td class="cell-hide-mobile">
      <img class="thumbnail admin-thumb" alt="">
    </td>
    <td class="cell-title">
      <div class="d-flex align-items-center gap-2">
        <img class="thumbnail admin-thumb d-md-none" alt="">
        <div style="min-width: 0">
          <div class="product-name"></div>
          <small class="sku text-muted fw-normal"></small>
        </div>
      </div>
    </td>
    <td class="category-name"></td>
    <td class="price text-end"></td>
    <td class="sale-price text-end fw-semibold"></td>
    <td class="status"></td>
    <td class="created-at text-muted"></td>
    <td class="cell-actions">
      <div class="admin-table-actions">
        <a class="btn btn-sm btn-outline-secondary edit-item"> Sửa </a>
        <button type="button" class="btn btn-sm btn-outline-danger delete-item"> Xóa </button>
      </div>
    </td>
  </tr>
</template>
