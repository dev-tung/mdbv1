<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title"><?= $id ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h1>
    <p class="admin-page-subtitle">Thông tin hiển thị trên website và dùng khi bán hàng.</p>
  </div>
  <div class="admin-page-actions">
    <a href="<?= route('/admin/products') ?>" class="btn btn-outline-secondary"> Quay lại </a>
  </div>
</div>

<form id="product-form" enctype="multipart/form-data" novalidate>
  <input type="hidden" id="product_id" value="<?= $id ?>">
  <div class="row g-3">
    <!-- LEFT -->
    <div class="col-lg-7">
      <div class="admin-card h-100 mb-0">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Thông tin chung</h2>
        </div>
        <div class="admin-card-body">
          <div class="row g-3">
            <!-- NAME -->
            <div class="col-12">
              <label class="form-label" for="name"> Tên sản phẩm </label>
              <input type="text" id="name" class="form-control" placeholder="Nhập tên sản phẩm">
            </div>
            <!-- PRICE -->
            <div class="col-sm-6">
              <label class="form-label" for="price"> Giá gốc </label>
              <input type="number" id="price" class="form-control" min="0" inputmode="numeric" placeholder="Nhập giá gốc">
            </div>
            <!-- SALE PRICE -->
            <div class="col-sm-6">
              <label class="form-label" for="sale_price"> Giá khuyến mãi </label>
              <input type="number" id="sale_price" class="form-control" min="0" inputmode="numeric" placeholder="Nhập giá khuyến mãi">
            </div>
            <!-- DESCRIPTION -->
            <div class="col-12">
              <label class="form-label" for="description"> Mô tả </label>
              <textarea id="description" rows="7" class="form-control" placeholder="Nhập mô tả sản phẩm"></textarea>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- RIGHT -->
    <div class="col-lg-5">
      <div class="admin-card h-100 mb-0">
        <div class="admin-card-header">
          <h2 class="admin-card-title">Phân loại &amp; hình ảnh</h2>
        </div>
        <div class="admin-card-body">
          <div class="row g-3">
            <!-- CATEGORY -->
            <div class="col-12">
              <label class="form-label" for="category_id">Danh mục</label>
              <div class="input-group">
                <select id="category_id" class="form-select">
                  <option value="">-- Chọn danh mục --</option>
                </select>
                <button
                  type="button"
                  class="btn btn-outline-secondary"
                  data-bs-toggle="modal"
                  data-bs-target="#category-modal"
                  aria-label="Thêm danh mục">
                  +
                </button>
              </div>
            </div>

            <!-- BRAND -->
            <div class="col-12">
              <label class="form-label" for="brand_id">Thương hiệu</label>
              <div class="input-group">
                <select id="brand_id" class="form-select">
                  <option value="">-- Chọn thương hiệu --</option>
                </select>
                <button
                  type="button"
                  class="btn btn-outline-secondary"
                  data-bs-toggle="modal"
                  data-bs-target="#brand-modal"
                  aria-label="Thêm thương hiệu">
                  +
                </button>
              </div>
            </div>

            <!-- STATUS -->
            <div class="col-12">
              <label class="form-label" for="status"> Trạng thái </label>
              <select id="status" class="form-select">
                <option value="active"> Đang bán </option>
                <option value="inactive"> Ngừng bán </option>
              </select>
            </div>
            <!-- THUMBNAIL -->
            <div class="col-12">
              <label class="form-label" for="thumbnail"> Ảnh sản phẩm </label>
              <input type="file" id="thumbnail" class="form-control" accept="image/*">
              <img id="thumbnail-preview" src="" alt="Ảnh xem trước" class="img-thumbnail mt-3 d-none" style="max-height:150px">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <!-- BUTTON -->
  <div class="admin-form-actions">
    <a href="<?= route('/admin/products') ?>" class="btn btn-outline-secondary"> Hủy </a>
    <button type="submit" class="btn btn-primary"> Lưu sản phẩm </button>
  </div>
</form>

<!-- CATEGORY MODAL -->
<div
  class="modal fade"
  id="category-modal"
  tabindex="-1"
  aria-labelledby="category-modal-label"
  aria-hidden="true"
>
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="category-modal-label">
          Thêm danh mục
        </h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Đóng">
        </button>
      </div>
      <div class="modal-body">
        <label for="category-name" class="form-label">
          Tên danh mục
        </label>
        <input
          type="text"
          id="category-name"
          class="form-control"
          placeholder="Nhập tên danh mục"
        >
      </div>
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
          id="btn-save-category">
          Lưu
        </button>
      </div>
    </div>
  </div>
</div>

<!-- BRAND MODAL -->
<div
  class="modal fade"
  id="brand-modal"
  tabindex="-1"
  aria-labelledby="brand-modal-label"
  aria-hidden="true"
>
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="brand-modal-label">
          Thêm thương hiệu
        </h5>
        <button
          type="button"
          class="btn-close"
          data-bs-dismiss="modal"
          aria-label="Đóng">
        </button>
      </div>
      <div class="modal-body">
        <label for="brand-name" class="form-label">
          Tên thương hiệu
        </label>
        <input
          type="text"
          id="brand-name"
          class="form-control"
          placeholder="Nhập tên thương hiệu"
        >
      </div>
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
          id="btn-save-brand">
          Lưu
        </button>
      </div>
    </div>
  </div>
</div>
