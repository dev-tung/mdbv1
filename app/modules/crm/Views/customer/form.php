<style>
  .customer-equipment-type-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .customer-equipment-type-button {
    min-height: var(--admin-ctl-h);
    padding: 0 0.75rem;
    border: 1px dashed var(--brand-green-600);
    border-radius: 999px;
    background: var(--brand-surface);
    color: var(--brand-green-900);
    font-size: var(--admin-ctl-fs);
    font-weight: 600;
  }

  .customer-equipment-type-button:hover {
    border-style: solid;
    background: var(--brand-green-200);
  }

  .customer-equipment-card {
    border-color: var(--admin-border);
    border-radius: var(--admin-radius);
    box-shadow: none !important;
    background: var(--admin-surface-muted);
  }

  .customer-equipment-card .card-body {
    padding: 14px;
  }

  .customer-stringing-picker {
    padding: 12px;
    border: 1px solid var(--admin-border);
    border-radius: var(--admin-radius);
    background: var(--admin-surface-muted);
  }

  [data-stringing-record] {
    background: var(--admin-surface);
    border-color: var(--admin-border) !important;
  }

  .customer-equipment-card .card-body,
  [data-stringing-record] {
    padding: 0.625rem !important;
  }
</style>

<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title"><?= $id ? 'Sửa khách hàng' : 'Thêm khách hàng' ?></h1>
    <p class="admin-page-subtitle">Thông tin liên hệ và thiết bị (vợt, giày, căng cước) của khách.</p>
  </div>
  <div class="admin-page-actions">
    <a href="<?= route('/admin/customers') ?>" class="btn btn-outline-secondary">Quay lại</a>
  </div>
</div>

<form id="customer-form" novalidate>

  <input type="hidden" id="customer_id" value="<?= $id ?>">

  <div class="admin-card">

    <div class="admin-card-header">
      <h2 class="admin-card-title">Thông tin khách hàng</h2>
    </div>

    <div class="admin-card-body">

      <div class="row g-3">

        <!-- NAME -->
        <div class="col-md-6">
          <label class="form-label" for="name">Tên khách hàng</label>

          <input
            type="text"
            id="name"
            class="form-control"
            placeholder="Nhập tên khách hàng">
        </div>


        <!-- CUSTOMER GROUP -->
        <div class="col-md-6">
          <label class="form-label" for="customer_group_id">Nhóm khách hàng</label>

          <div class="input-group">
            <select id="customer_group_id" class="form-select">
              <option value="">-- Chọn nhóm khách hàng --</option>
            </select>

            <button
              type="button"
              class="btn btn-outline-secondary"
              data-bs-toggle="modal"
              data-bs-target="#customer-group-modal"
              aria-label="Thêm nhóm khách hàng">
              +
            </button>
          </div>
        </div>


        <!-- PHONE -->
        <div class="col-md-6">
          <label class="form-label" for="phone">Số điện thoại</label>

          <input
            type="tel"
            id="phone"
            class="form-control"
            placeholder="Nhập số điện thoại">
        </div>


        <!-- EMAIL -->
        <div class="col-md-6">
          <label class="form-label" for="email">Email</label>

          <input
            type="email"
            id="email"
            class="form-control"
            placeholder="Nhập email">
        </div>


        <!-- DESCRIPTION -->
        <div class="col-md-6">
          <label class="form-label" for="description">Mô tả</label>

          <textarea
            id="description"
            rows="3"
            class="form-control"
            placeholder="Nhập mô tả khách hàng"></textarea>
        </div>


        <!-- ADDRESS -->
        <div class="col-md-6">
          <label class="form-label" for="address">Địa chỉ</label>

          <textarea
            id="address"
            rows="3"
            class="form-control"
            placeholder="Nhập địa chỉ khách hàng"></textarea>
        </div>

      </div>

    </div>

  </div>


  <section class="admin-card customer-equipment-section mb-0">

    <div class="admin-card-header">
      <div>
        <h2 class="admin-card-title">Thiết bị</h2>
        <p class="admin-page-subtitle mt-1">Chọn loại thiết bị để thêm thông tin cho khách hàng</p>
      </div>

      <div class="customer-equipment-type-buttons">
        <button type="button" class="customer-equipment-type-button" id="add-customer-racket">
          + Vợt
        </button>
        <button type="button" class="customer-equipment-type-button" id="add-customer-shoe">
          + Giày
        </button>
        <button type="button" class="customer-equipment-type-button" id="add-customer-stringing">
          + Căng cước
        </button>
      </div>
    </div>

    <div class="admin-card-body">

      <div id="customer-stringing-picker" class="customer-stringing-picker d-none mb-3">
        <h3 class="h6 mb-2">Chọn vợt để thêm lần căng cước</h3>
        <div id="customer-stringing-racket-options" class="d-grid gap-2"></div>
        <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="cancel-stringing-picker">
          Hủy chọn
        </button>
      </div>

      <div id="customer-rackets" class="vstack gap-3"></div>
      <div id="customer-shoes" class="vstack gap-3 mt-3"></div>

    </div>

  </section>


  <!-- BUTTON -->
  <div class="admin-form-actions">
    <a href="<?= route('/admin/customers') ?>" class="btn btn-outline-secondary">Hủy</a>
    <button
      type="submit"
      class="btn btn-primary">
      Lưu khách hàng
    </button>
  </div>

</form>

<template id="customer-racket-template">
  <div class="card customer-equipment-card">
    <div class="card-body">
      <input type="hidden" data-racket-field="id">
      <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h3 class="h6 fw-bold mb-0 equipment-card-title"></h3>
        <button type="button" class="btn btn-sm btn-outline-danger remove-customer-racket">Bỏ vợt</button>
      </div>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Thương hiệu</label>
          <input type="text" class="form-control" data-racket-field="brand" maxlength="100">
        </div>
        <div class="col-md-6">
          <label class="form-label">Tên / model vợt</label>
          <input type="text" class="form-control" data-racket-field="model" maxlength="150">
        </div>
        <div class="col-12">
          <label class="form-label">Ghi chú</label>
          <input type="text" class="form-control" data-racket-field="note" maxlength="1000">
        </div>
      </div>
      <div class="mt-4 d-none" data-stringing-section>
        <div class="mb-2">
          <h4 class="h6 mb-0">Lịch sử căng cước</h4>
        </div>
        <p class="form-text">Các lần căng đã lưu được giữ nguyên; thêm lần mới để ghi tiếp lịch sử.</p>
        <div class="vstack gap-2" data-stringing-list></div>
      </div>
    </div>
  </div>
</template>

<template id="customer-stringing-template">
  <div class="border rounded p-3" data-stringing-record>
    <input type="hidden" data-stringing-field="id">
    <div class="row g-2 align-items-end">
      <div class="col-6 col-md-3">
        <label class="form-label">Loại cước</label>
        <input type="text" class="form-control" data-stringing-field="string_type" maxlength="100">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label">Mức căng</label>
        <input type="text" class="form-control" data-stringing-field="tension" maxlength="40" placeholder="Ví dụ: 24 lbs">
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label">Ngày căng</label>
        <input type="date" class="form-control" data-stringing-field="strung_at">
      </div>
      <div class="col-6 col-md-3">
        <label class="form-label">Ghi chú</label>
        <input type="text" class="form-control" data-stringing-field="note" maxlength="1000">
      </div>
      <div class="col-12 col-md-1 text-end">
        <button type="button" class="btn btn-sm btn-outline-danger remove-stringing-record">Bỏ</button>
      </div>
    </div>
  </div>
</template>

<template id="customer-shoe-template">
  <div class="card customer-equipment-card">
    <div class="card-body">
      <input type="hidden" data-shoe-field="id">
      <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
        <h3 class="h6 fw-bold mb-0 equipment-card-title"></h3>
        <button type="button" class="btn btn-sm btn-outline-danger remove-customer-shoe">Bỏ giày</button>
      </div>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Thương hiệu</label>
          <input type="text" class="form-control" data-shoe-field="brand" maxlength="100">
        </div>
        <div class="col-md-5">
          <label class="form-label">Tên / model giày</label>
          <input type="text" class="form-control" data-shoe-field="model" maxlength="150">
        </div>
        <div class="col-md-3">
          <label class="form-label">Cỡ giày</label>
          <input type="text" class="form-control" data-shoe-field="size" maxlength="20" placeholder="Ví dụ: 39.5">
        </div>
        <div class="col-12">
          <label class="form-label">Ghi chú</label>
          <input type="text" class="form-control" data-shoe-field="note" maxlength="1000">
        </div>
      </div>
    </div>
  </div>
</template>


<!-- =================================================
     CUSTOMER GROUP MODAL
================================================= -->

<div
  class="modal fade"
  id="customer-group-modal"
  tabindex="-1"
  aria-labelledby="customer-group-modal-label"
  aria-hidden="true"
>
  <div class="modal-dialog modal-dialog-centered">

    <div class="modal-content">

      <!-- HEADER -->
      <div class="modal-header">

        <h5
          class="modal-title"
          id="customer-group-modal-label">
          Thêm nhóm khách hàng
        </h5>

        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Đóng">
        </button>

      </div>


      <!-- BODY -->
      <div class="modal-body">

        <label
          for="customer-group-name"
          class="form-label">
          Tên nhóm khách hàng
        </label>

        <input
          type="text"
          id="customer-group-name"
          class="form-control"
          placeholder="Nhập tên nhóm khách hàng">

      </div>


      <!-- FOOTER -->
      <div class="modal-footer">

        <button
          type="button"
          class="btn btn-outline-secondary"
          data-bs-dismiss="modal">
          Đóng
        </button>

        <button
          type="button"
          class="btn btn-primary"
          id="btn-save-customer-group">
          Lưu
        </button>

      </div>

    </div>

  </div>
</div>
