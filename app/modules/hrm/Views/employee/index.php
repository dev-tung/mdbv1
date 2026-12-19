<div class="admin-page-header">

  <div>
    <h1 class="admin-page-title">Nhân viên</h1>
    <p class="admin-page-subtitle">Tổng <strong id="sum-total-employee">0</strong> nhân viên</p>
  </div>

  <div class="admin-page-actions">
    <a
      href="<?= route('/admin/employees/create') ?>"
      class="btn btn-primary">
      Thêm nhân viên
    </a>
  </div>

</div>


<div class="admin-card">

  <!-- FILTER -->

  <div class="admin-card-header">

    <div class="admin-filters w-100">

      <div class="admin-search admin-filter-wide">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
        <input
          type="search"
          id="filter-keyword"
          class="form-control form-control-sm"
          placeholder="Tìm nhân viên"
          aria-label="Tìm nhân viên">
      </div>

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
          <th>Tên nhân viên</th>
          <th>Số điện thoại</th>
          <th>Email</th>
          <th>Địa chỉ</th>
          <th>Ngày tạo</th>
          <th class="text-end">Hành động</th>
        </tr>

      </thead>


      <tbody id="employee-table-body">

        <tr>

          <td colspan="7" class="admin-empty">
            Đang tải dữ liệu...
          </td>

        </tr>

      </tbody>

    </table>

  </div>

</div>



<!-- ROW TEMPLATE -->

<template id="employee-row-template">

  <tr data-id="">

    <td class="index text-muted cell-hide-mobile"></td>

    <td class="employee-name cell-title"></td>

    <td class="phone"></td>

    <td class="email"></td>

    <td class="address cell-wide"></td>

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
