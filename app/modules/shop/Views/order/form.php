<style>
  #order-form .position-relative > .list-group.position-absolute {
    max-height: 50vh;
    overflow-y: auto;
  }
</style>

<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title"><?= $id ? 'Sửa đơn hàng' : 'Thêm đơn hàng' ?></h1>
    <p class="admin-page-subtitle">Chọn khách hàng, thêm sản phẩm và cập nhật thanh toán.</p>
  </div>
  <div class="admin-page-actions">
    <a href="<?= route('/admin/orders') ?>" class="btn btn-outline-secondary">Quay lại</a>
  </div>
</div>

<form id="order-form" novalidate>
  <input type="hidden" id="order_id" value="<?= $id ?>">

  <!-- INFO -->
  <div class="admin-card">

    <div class="admin-card-header">
      <h2 class="admin-card-title">Thông tin đơn</h2>
    </div>

    <div class="admin-card-body">

      <div class="row g-3">

        <!-- Customer -->
        <div class="col-md-6 col-xl-4 position-relative">
          <label class="form-label" for="customer_search">Khách hàng</label>

          <input
            type="text"
            id="customer_search"
            class="form-control"
            placeholder="Tìm khách hàng..."
            autocomplete="off">

          <input type="hidden" id="customer_id">

          <div
            id="customer_suggestions"
            class="list-group position-absolute d-none">
          </div>
        </div>


        <!-- Status -->
        <div class="col-md-6 col-xl-4">
          <label class="form-label" for="status">Trạng thái</label>

          <select
            id="status"
            class="form-select">
          </select>
        </div>


        <!-- Description -->
        <div class="col-12 col-xl-4">
          <label class="form-label" for="description">Mô tả</label>

          <input
            type="text"
            id="description"
            class="form-control"
            placeholder="Nhập mô tả đơn hàng">
        </div>


        <!-- VAT -->
        <div class="col-sm-4">
          <label class="form-label" for="vat_rate">VAT (%)</label>

          <input
            type="number"
            id="vat_rate"
            class="form-control"
            min="0"
            max="100"
            inputmode="decimal">
        </div>


        <!-- Payment -->
        <div class="col-sm-4">
          <label class="form-label" for="payment">Thanh toán</label>

          <select
            id="payment"
            class="form-select">
          </select>
        </div>


        <!-- Paid -->
        <div
          class="col-sm-4 d-none"
          id="paid_amount_wrapper">

          <label class="form-label" for="paid_amount">
            Đã thanh toán
          </label>

          <input
            type="number"
            id="paid_amount"
            class="form-control"
            min="0"
            inputmode="numeric">
        </div>

      </div>

    </div>

  </div>


  <!-- PRODUCTS -->
  <div class="admin-card mb-0">

    <div class="admin-card-header">

      <h2 class="admin-card-title">Sản phẩm</h2>

      <div class="position-relative w-100">
        <input
          type="text"
          id="product_search"
          class="form-control"
          placeholder="Tìm và thêm sản phẩm..."
          autocomplete="off"
          aria-label="Tìm sản phẩm">

        <div
          id="product_suggestions"
          class="list-group position-absolute d-none">
        </div>
      </div>

    </div>


    <div class="table-responsive">

      <table class="table align-middle table-stack">

        <thead>

          <tr>
            <th>Tên</th>
            <th style="min-width: 90px">SL</th>
            <th style="min-width: 130px">Giá bán</th>
            <th class="text-end">Thành tiền</th>
            <th class="text-end">VAT</th>
            <th class="text-end">Tổng sau VAT</th>
            <th class="text-center">Quà tặng</th>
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


  <!-- Submit -->
  <div class="admin-form-actions">
    <a href="<?= route('/admin/orders') ?>" class="btn btn-outline-secondary">Hủy</a>

    <button
      type="submit"
      class="btn btn-primary">
      Lưu đơn hàng
    </button>
  </div>

</form>



<template id="order-item-template">

  <tr>

    <!-- Product -->
    <td class="product-name cell-title"></td>


    <!-- Quantity -->
    <td>

      <input
        type="number"
        class="form-control form-control-sm quantity"
        min="1"
        inputmode="numeric"
        aria-label="Số lượng">

    </td>


    <!-- Selling Price -->
    <td>

      <input
        type="number"
        class="form-control form-control-sm selling-price"
        min="0"
        inputmode="numeric"
        aria-label="Giá bán">

    </td>


    <!-- Subtotal -->
    <td class="subtotal_amount text-end"></td>


    <!-- VAT -->
    <td class="vat_amount text-end"></td>


    <!-- Total -->
    <td class="total_amount text-end fw-semibold"></td>


    <!-- Gift -->
    <td class="text-center">

      <input
        type="checkbox"
        class="form-check-input is-gift"
        aria-label="Quà tặng">

    </td>


    <!-- Remove -->
    <td class="cell-actions text-end">

      <button
        type="button"
        class="btn btn-sm btn-outline-danger remove-item">

        Xóa

      </button>

    </td>

  </tr>

</template>
