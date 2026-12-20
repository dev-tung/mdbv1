<div class="admin-page-header">

  <div>
    <h1 class="admin-page-title">Khách hàng</h1>
    <p class="admin-page-subtitle">Tổng <strong id="sum-total-customer">0</strong> khách hàng</p>
  </div>

  <div class="admin-page-actions">
    <a
      href="<?= route('/admin/customers/create') ?>"
      class="btn btn-primary">
      Thêm khách hàng
    </a>
  </div>

</div>


<div id="customer-list-container" class="admin-card">

  <!-- FILTER -->

  <div class="admin-card-header">

    <div class="admin-filters w-100">

      <div class="admin-search admin-filter-wide">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input
          type="search"
          id="filter-keyword"
          class="form-control form-control-sm"
          placeholder="Tìm thông tin khách hàng và thiết bị"
          aria-label="Tìm khách hàng">
      </div>

      <select id="filter-group" class="form-select form-select-sm" aria-label="Nhóm khách hàng">
        <option value="">Tất cả nhóm</option>
      </select>

      <input
        type="date"
        id="filter-date-from"
        class="form-control form-control-sm"
        aria-label="Từ ngày">

      <input
        type="date"
        id="filter-date-to"
        class="form-control form-control-sm"
        aria-label="Đến ngày">

    </div>

  </div>


  <!-- TABLE -->

  <div class="table-responsive">

    <table class="table align-middle table-stack">

      <thead>

        <tr>
          <th>#</th>
          <th>Tên khách hàng</th>
          <th>Số điện thoại</th>
          <th>Email</th>
          <th>Địa chỉ</th>
          <th>Giày / vợt / căng cước</th>
          <th>Ngày tạo</th>
          <th class="text-end">Hành động</th>
        </tr>

      </thead>


      <tbody id="customer-table-body">

        <tr>

          <td colspan="8" class="admin-empty">
            Đang tải dữ liệu...
          </td>

        </tr>

      </tbody>

    </table>

  </div>

</div>



<!-- ROW TEMPLATE -->

<template id="customer-row-template">

  <tr data-id="">

    <td class="index text-muted cell-hide-mobile"></td>

    <td class="customer-name-cell cell-title">
      <!-- Mobile: tên bên trái, SĐT bên phải; dưới là "Nhóm - Địa chỉ" dùng cả chiều ngang -->
      <div class="customer-title-row">
        <span class="customer-name"></span>
        <span class="customer-phone-mobile d-md-none"></span>
      </div>
      <small class="customer-meta d-block text-muted fw-normal">
        <span class="customer-group"></span><span class="customer-address d-md-none"></span>
      </small>
    </td>

    <td class="phone cell-hide-mobile"></td>

    <td class="email"></td>

    <td class="address cell-wide cell-hide-mobile"></td>

    <td class="equipment cell-wide cell-hide-label">
      <div class="d-flex flex-wrap gap-1 equipment-badges"></div>
    </td>

    <td class="created-at text-muted"></td>

    <td class="cell-actions">

      <div class="admin-table-actions">

        <a
          class="btn btn-sm btn-outline-secondary edit-item">
          Sửa
        </a>

        <button
          type="button"
          class="btn btn-sm btn-outline-danger delete-item">
          Xóa
        </button>

      </div>

    </td>

  </tr>

</template>
