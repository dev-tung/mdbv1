<div class="admin-page-header">
  <div>
    <h1 class="admin-page-title">Báo cáo doanh thu</h1>
    <p class="admin-page-subtitle">Doanh thu và lợi nhuận theo sản phẩm trong ngày, tháng hoặc năm.</p>
  </div>
</div>

<!-- Tổng hợp -->
<div class="admin-stats">
  <div class="admin-stat">
    <div class="admin-stat-label">Tổng số lượng</div>
    <div class="admin-stat-value" id="total-quantity">0</div>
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
  <!-- ------------------------------- -->
  <!-- Filter: mode + date/month/year -->
  <!-- ------------------------------- -->
  <div class="admin-card-header">
    <div class="admin-filters w-100">
      <select id="mode" class="form-select form-select-sm" aria-label="Xem theo">
        <option value="day">Ngày</option>
        <option value="month">Tháng</option>
        <option value="year">Năm</option>
      </select>

      <input type="date" id="input-date" class="form-control form-control-sm" aria-label="Ngày">
      <input type="number" id="input-year" class="form-control form-control-sm" placeholder="Năm" aria-label="Năm" inputmode="numeric" style="display:none;">
      <input type="number" id="input-month" class="form-control form-control-sm" placeholder="Tháng" aria-label="Tháng" inputmode="numeric" min="1" max="12" style="display:none;">

      <!-- Filter tìm sản phẩm -->
      <input type="search" id="filter-name" class="form-control form-control-sm admin-filter-wide" placeholder="Tìm theo tên sản phẩm" aria-label="Tìm theo tên sản phẩm">
      <button id="btn-filter" type="button" class="btn btn-sm btn-primary">Lọc</button>
    </div>
  </div>

  <!-- ------------------------------- -->
  <!-- Table chi tiết -->
  <!-- ------------------------------- -->
  <div class="table-responsive">
    <table class="table align-middle table-stack">
      <thead>
        <tr>
          <th>Tên sản phẩm</th>
          <th class="text-end">Số lượng</th>
          <th class="text-end">Đơn giá</th>
          <th class="text-end">Giá nhập</th>
          <th class="text-end">Doanh thu</th>
          <th class="text-end">Lợi nhuận</th>
          <th>Ngày xuất</th>
        </tr>
      </thead>
      <tbody id="report-table-body">
        <tr>
          <td colspan="7" class="admin-empty">Đang tải dữ liệu...</td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Phân trang -->
  <nav aria-label="Phân trang" class="admin-card-footer justify-content-center overflow-auto">
    <ul class="pagination pagination-sm mb-0" id="pagination">
      <!-- JS render pagination -->
    </ul>
  </nav>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  let allRevenues = [];
  let totalSummary = {
    total_quantity: 0,
    total_revenue: 0,
    total_profit: 0,
  };

  let currentPage = 1;
  const itemsPerPage = 100;

  const modeSelect = document.getElementById("mode");
  const inputDate = document.getElementById("input-date");
  const inputYear = document.getElementById("input-year");
  const inputMonth = document.getElementById("input-month");
  const btnFilter = document.getElementById("btn-filter");
  const filterInput = document.getElementById("filter-name");

  /* ===============================
   * FORMAT TIỀN
   * =============================== */
  function formatVND(value) {
    return Number(value || 0).toLocaleString("vi-VN", {
      style: "currency",
      currency: "VND",
    });
  }

  /* ===============================
   * INPUT MODE
   * =============================== */
  modeSelect.addEventListener("change", function () {
    const mode = this.value;

    inputDate.style.display = mode === "day" ? "inline-block" : "none";
    inputYear.style.display =
      mode === "year" || mode === "month" ? "inline-block" : "none";
    inputMonth.style.display = mode === "month" ? "inline-block" : "none";
  });

  /* ===============================
   * LOAD API
   * =============================== */
  async function loadRevenues(params = {}) {
    try {
      const query = new URLSearchParams(params).toString();

      const res = await fetch("/api/report/revenue?" + query);
      const json = await res.json();

      if (json.success) {
        // Kết quả từ Stored Procedure
        allRevenues = json.data?.[0] || [];

        totalSummary = json.data?.[1]?.[0] || {
          total_quantity: 0,
          total_revenue: 0,
          total_profit: 0,
        };
      } else {
        allRevenues = [];
        totalSummary = {
          total_quantity: 0,
          total_revenue: 0,
          total_profit: 0,
        };
      }

      currentPage = 1;
      renderTable(filteredRevenues());
    } catch (err) {
      console.error(err);

      allRevenues = [];
      totalSummary = {
        total_quantity: 0,
        total_revenue: 0,
        total_profit: 0,
      };

      renderTable([]);
    }
  }

  /* ===============================
   * TÍNH TỔNG (KHI FILTER TÊN)
   * =============================== */
  function calculateSummary(data) {
    return data.reduce(
      (acc, item) => {
        acc.total_quantity += Number(item.quantity) || 0;
        acc.total_revenue += Number(item.revenue) || 0;
        acc.total_profit += Number(item.profit) || 0;
        return acc;
      },
      {
        total_quantity: 0,
        total_revenue: 0,
        total_profit: 0,
      }
    );
  }

  /* ===============================
   * FILTER TÊN
   * =============================== */
  filterInput.addEventListener("input", function () {
    currentPage = 1;
    renderTable(filteredRevenues());
  });

  function filteredRevenues() {
    const keyword = filterInput.value.trim().toLowerCase();

    if (!keyword) {
      return allRevenues;
    }

    return allRevenues.filter((item) =>
      (item.product_name || "").toLowerCase().includes(keyword)
    );
  }

  /* ===============================
   * RENDER TABLE
   * =============================== */
  function renderTable(items) {
    const tbody = document.getElementById("report-table-body");

    tbody.innerHTML = "";

    if (!items.length) {
      tbody.innerHTML = `
        <tr>
          <td colspan="7" class="admin-empty">
            Không có dữ liệu
          </td>
        </tr>
      `;

      renderPagination(0);
      renderSummary(null);

      return;
    }

    const start = (currentPage - 1) * itemsPerPage;

    const pageItems = items.slice(start, start + itemsPerPage);

    pageItems.forEach((item, index) => {
      const tr = document.createElement("tr");

      tr.innerHTML = `
          <td class="cell-title">${item.product_name}</td>
          <td class="text-end">${item.quantity}</td>
          <td class="text-end">${formatVND(item.selling_price)}</td>
          <td class="text-end">${formatVND(item.purchase_price)}</td>
          <td class="text-end fw-semibold">${formatVND(item.revenue)}</td>
          <td class="text-end">${formatVND(item.profit)}</td>
          <td class="text-muted">${item.created_at}</td>
      `;

      tbody.appendChild(tr);
    });

    renderPagination(items.length);

    if (filterInput.value.trim()) {
      renderSummary(items);
    } else {
      renderSummary(null);
    }
  }

  /* ===============================
   * SUMMARY
   * =============================== */
  function renderSummary(items = null) {
    const summary =
      items === null
        ? totalSummary
        : calculateSummary(items);

    document.getElementById("total-quantity").textContent =
      summary.total_quantity || 0;

    document.getElementById("total-revenue").textContent =
      formatVND(summary.total_revenue);

    document.getElementById("total-profit").textContent =
      formatVND(summary.total_profit);
  }

  /* ===============================
   * PAGINATION
   * =============================== */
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

        renderTable(filteredRevenues());
      });

      pagination.appendChild(li);
    }
  }

  /* ===============================
   * FILTER
   * =============================== */
  btnFilter.addEventListener("click", function () {
    const mode = modeSelect.value;

    const params = {
      mode,
    };

    if (mode === "day") {
      params.date = inputDate.value;
    } else if (mode === "month") {
      params.month = inputMonth.value || new Date().getMonth() + 1;
      params.year = inputYear.value || new Date().getFullYear();
    } else {
      params.year = inputYear.value || new Date().getFullYear();
    }

    loadRevenues(params);
  });

  /* ===============================
   * INIT
   * =============================== */
  inputDate.value = new Date().toISOString().split("T")[0];

  loadRevenues({
    mode: "day",
    date: inputDate.value,
  });
});
</script>
