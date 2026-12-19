<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Báo cáo khách mua hàng</h1>
    <p class="admin-page-subtitle">Số đơn, doanh thu và lợi nhuận theo từng khách hàng.</p>
  </div>
</div>

<!-- =============================== -->
<!-- SUMMARY -->
<!-- =============================== -->
<div class="admin-stats">
  <div class="admin-stat">
    <div class="admin-stat-label">Số khách</div>
    <div class="admin-stat-value" id="total-customers">0</div>
  </div>
  <div class="admin-stat">
    <div class="admin-stat-label">Tổng doanh thu</div>
    <div class="admin-stat-value" id="total-revenue">0</div>
  </div>
  <div class="admin-stat admin-stat--success">
    <div class="admin-stat-label">Tổng lợi nhuận</div>
    <div class="admin-stat-value" id="total-profit">0</div>
  </div>
</div>

<div class="admin-card">

  <!-- =============================== -->
  <!-- FILTER -->
  <!-- =============================== -->
  <div class="admin-card-header">
    <div class="admin-filters w-100">

      <!-- Filter tên + nhóm -->
      <input
        type="search"
        id="filter-name"
        class="form-control form-control-sm admin-filter-wide"
        placeholder="Tìm theo tên khách hàng"
        aria-label="Tìm theo tên khách hàng"
      >
      <select id="filter-group" class="form-select form-select-sm" aria-label="Nhóm khách hàng">
        <option value="">Tất cả nhóm</option>
      </select>

      <!-- Filter thời gian -->
      <input type="date" id="date-from" class="form-control form-control-sm" aria-label="Từ ngày">
      <input type="date" id="date-to" class="form-control form-control-sm" aria-label="Đến ngày">
      <button id="btn-filter" type="button" class="btn btn-sm btn-primary">Lọc</button>
    </div>
  </div>

  <!-- =============================== -->
  <!-- TABLE -->
  <!-- =============================== -->
  <div class="table-responsive">
    <table class="table align-middle table-stack">
      <thead>
        <tr>
          <th>#</th>
          <th>Tên khách hàng</th>
          <th>Nhóm KH</th>
          <th>SĐT</th>
          <th class="text-end">Số đơn</th>
          <th class="text-end">Tổng SL</th>
          <th class="text-end">Doanh thu</th>
          <th class="text-end">Lợi nhuận</th>
        </tr>
      </thead>
      <tbody id="report-table-body">
        <tr>
          <td colspan="8" class="admin-empty">Đang tải dữ liệu...</td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- =============================== -->
  <!-- PAGINATION -->
  <!-- =============================== -->
  <nav aria-label="Phân trang" class="admin-card-footer justify-content-center overflow-auto">
    <ul class="pagination pagination-sm mb-0" id="pagination"></ul>
  </nav>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

  let allCustomers = [];
  let currentPage = 1;
  const itemsPerPage = 100;

  const dateFrom = document.getElementById("date-from");
  const dateTo = document.getElementById("date-to");
  const btnFilter = document.getElementById("btn-filter");
  const filterName = document.getElementById("filter-name");
  const filterGroup = document.getElementById("filter-group");

  function formatVND(value) {
    return Number(value || 0).toLocaleString("vi-VN", {
      style: "currency",
      currency: "VND"
    });
  }

  // ===============================
  // LOAD DATA
  // ===============================
  async function loadCustomers(params = {}) {

    try {

      const query = new URLSearchParams(params).toString();

      const response = await fetch(`/api/report/buyer?${query}`);

      if (!response.ok) {
        throw new Error("Không thể tải dữ liệu");
      }

      const json = await response.json();

      allCustomers =
        json.success &&
        Array.isArray(json.data) &&
        Array.isArray(json.data[0])
          ? json.data[0]
          : [];

      currentPage = 1;

      renderGroupFilter(allCustomers);

      const items = filteredCustomers();

      renderTable(items);

      renderSummary(items);

    } catch (error) {

      console.error(error);

      allCustomers = [];

      renderTable([]);

      renderSummary([]);

    }

  }

  // ===============================
  // FILTER
  // ===============================
  filterName.addEventListener("input", applyClientFilter);

  filterGroup.addEventListener("change", applyClientFilter);

  function applyClientFilter() {

    currentPage = 1;

    const items = filteredCustomers();

    renderTable(items);

    renderSummary(items);

  }

  function filteredCustomers() {

    const keyword = filterName.value.trim().toLowerCase();

    const groupId = filterGroup.value;

    return allCustomers.filter(item => {

      const matchName =
        String(item.customer_name || "")
          .toLowerCase()
          .includes(keyword);

      const matchGroup =
        !groupId ||
        String(item.customer_group_id) === groupId;

      return matchName && matchGroup;

    });

  }

  // ===============================
  // SUMMARY
  // ===============================
  function renderSummary(items) {

    const totalCustomers = items.length;

    const totalRevenue = items.reduce(
      (sum, item) => sum + Number(item.total_revenue || 0),
      0
    );

    const totalProfit = items.reduce(
      (sum, item) => sum + Number(item.total_profit || 0),
      0
    );

    document.getElementById("total-customers").textContent =
      totalCustomers;

    document.getElementById("total-revenue").textContent =
      formatVND(totalRevenue);

    document.getElementById("total-profit").textContent =
      formatVND(totalProfit);

  }

  // ===============================
  // TABLE
  // ===============================
  function renderTable(items) {

    const tbody = document.getElementById("report-table-body");

    tbody.innerHTML = "";

    if (!items.length) {

      tbody.innerHTML = `
        <tr>
          <td colspan="8" class="admin-empty">
            Không có dữ liệu
          </td>
        </tr>
      `;

      renderPagination(0);

      return;

    }

    const start = (currentPage - 1) * itemsPerPage;

    const pageItems = items.slice(start, start + itemsPerPage);

    pageItems.forEach((item, index) => {

      tbody.insertAdjacentHTML("beforeend", `
        <tr>
          <td class="text-muted cell-hide-mobile">${start + index + 1}</td>
          <td class="cell-title">${item.customer_name}</td>
          <td>${item.customer_group_name || "—"}</td>
          <td>${item.phone || "—"}</td>
          <td class="text-end">${item.total_orders}</td>
          <td class="text-end">${item.total_quantity}</td>
          <td class="text-end fw-semibold">${formatVND(item.total_revenue)}</td>
          <td class="text-end">${formatVND(item.total_profit)}</td>
        </tr>
      `);

    });

    renderPagination(items.length);

  }

  // ===============================
  // PAGINATION
  // ===============================
  function renderPagination(totalItems) {

    const totalPages = Math.ceil(totalItems / itemsPerPage);

    const pagination = document.getElementById("pagination");

    pagination.innerHTML = "";

    for (let i = 1; i <= totalPages; i++) {

      const li = document.createElement("li");

      li.className = `page-item ${i === currentPage ? "active" : ""}`;

      li.innerHTML = `
        <a class="page-link" href="#">
          ${i}
        </a>
      `;

      li.addEventListener("click", function (e) {

        e.preventDefault();

        currentPage = i;

        renderTable(filteredCustomers());

      });

      pagination.appendChild(li);

    }

  }

  // ===============================
  // GROUP FILTER
  // ===============================
  function renderGroupFilter(customers) {

    const groups = {};

    customers.forEach(item => {

      if (item.customer_group_id) {

        groups[item.customer_group_id] =
          item.customer_group_name;

      }

    });

    filterGroup.innerHTML =
      `<option value="">Tất cả nhóm</option>`;

    Object.entries(groups).forEach(([id, name]) => {

      const option = document.createElement("option");

      option.value = id;

      option.textContent = name;

      filterGroup.appendChild(option);

    });

  }

  // ===============================
  // DATE FILTER
  // ===============================
  btnFilter.addEventListener("click", function () {

    loadCustomers({
      from_date: dateFrom.value,
      to_date: dateTo.value
    });

  });

  // ===============================
  // INIT
  // ===============================
  const now = new Date();

  const firstDay = new Date(
    now.getFullYear(),
    now.getMonth(),
    1
  );

  dateFrom.value = firstDay.toISOString().split("T")[0];

  dateTo.value = now.toISOString().split("T")[0];

  loadCustomers({
    from_date: dateFrom.value,
    to_date: dateTo.value
  });

});
</script>