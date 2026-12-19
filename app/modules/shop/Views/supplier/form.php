<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title"><?= $id ? 'Sửa nhà cung cấp' : 'Thêm nhà cung cấp' ?></h1>
    <p class="admin-page-subtitle">Thông tin liên hệ dùng khi lập phiếu mua hàng.</p>
  </div>
  <div class="admin-page-actions">
    <a href="<?= route('/admin/suppliers') ?>" class="btn btn-outline-secondary"> Quay lại </a>
  </div>
</div>

<form id="supplier-form" novalidate>
  <input type="hidden" id="supplier_id" value="<?= $id ?>">

  <div class="admin-card mb-0">
    <div class="admin-card-header">
      <h2 class="admin-card-title">Thông tin nhà cung cấp</h2>
    </div>
    <div class="admin-card-body">
      <div class="row g-3">
        <!-- NAME -->
        <div class="col-12">
          <label class="form-label" for="name"> Tên nhà cung cấp </label>
          <input
            type="text"
            id="name"
            class="form-control"
            placeholder="Nhập tên nhà cung cấp">
        </div>

        <!-- PHONE -->
        <div class="col-md-6">
          <label class="form-label" for="phone"> Số điện thoại </label>
          <input
            type="tel"
            id="phone"
            class="form-control"
            placeholder="Nhập số điện thoại">
        </div>

        <!-- EMAIL -->
        <div class="col-md-6">
          <label class="form-label" for="email"> Email </label>
          <input
            type="email"
            id="email"
            class="form-control"
            placeholder="Nhập email">
        </div>

        <!-- DESCRIPTION -->
        <div class="col-md-6">
          <label class="form-label" for="description"> Mô tả </label>
          <textarea
            id="description"
            rows="3"
            class="form-control"
            placeholder="Nhập mô tả nhà cung cấp"></textarea>
        </div>

        <!-- ADDRESS -->
        <div class="col-md-6">
          <label class="form-label" for="address"> Địa chỉ </label>
          <textarea
            id="address"
            rows="3"
            class="form-control"
            placeholder="Nhập địa chỉ nhà cung cấp"></textarea>
        </div>
      </div>
    </div>
  </div>

  <!-- BUTTON -->
  <div class="admin-form-actions">
    <a href="<?= route('/admin/suppliers') ?>" class="btn btn-outline-secondary"> Hủy </a>
    <button type="submit" class="btn btn-primary">
      Lưu nhà cung cấp
    </button>
  </div>
</form>
