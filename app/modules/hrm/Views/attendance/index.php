<div class="admin-page-header">

  <div>
    <h1 class="admin-page-title">Chấm công</h1>
    <p class="admin-page-subtitle">Giờ vào, giờ ra và thời gian làm việc của nhân viên.</p>
  </div>

  <div class="admin-page-actions">

    <button
      type="button"
      class="btn btn-primary"
      onclick="checkIn()">
      Check-in
    </button>


    <button
      type="button"
      class="btn btn-outline-danger"
      onclick="checkOut()">
      Check-out
    </button>

  </div>

</div>



<!-- SUMMARY -->

<div class="admin-stats">

  <div class="admin-stat">
    <div class="admin-stat-label">Tổng</div>
    <div class="admin-stat-value" id="sum-total-attendance">0</div>
  </div>


  <div class="admin-stat admin-stat--success">
    <div class="admin-stat-label">Đã check-in</div>
    <div class="admin-stat-value" id="sum-in">0</div>
  </div>


  <div class="admin-stat">
    <div class="admin-stat-label">Đã check-out</div>
    <div class="admin-stat-value" id="sum-out">0</div>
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
          <th>Nhân viên</th>
          <th>Check-in</th>
          <th>Check-out</th>
          <th class="text-end">Thời gian làm</th>
          <th>Trạng thái</th>
        </tr>

      </thead>


      <tbody id="attendance-table-body">

        <tr>

          <td colspan="6" class="admin-empty">
            Đang tải dữ liệu...
          </td>

        </tr>

      </tbody>


    </table>

  </div>



  <!-- PAGINATION -->

  <nav aria-label="Phân trang" class="admin-card-footer justify-content-center overflow-auto">

    <ul
      class="pagination pagination-sm mb-0"
      id="pagination">
    </ul>

  </nav>

</div>



<script>


let attendanceData = [];

let currentPage = 1;

const itemsPerPage = 100;



loadAttendance();



document
  .getElementById("filter-keyword")
  .addEventListener(
    "input",
    function(){

      currentPage = 1;

      loadAttendance();

    }
  );


document
  .getElementById("filter-date-from")
  .addEventListener(
    "change",
    function(){

      currentPage = 1;

      loadAttendance();

    }
  );


document
  .getElementById("filter-date-to")
  .addEventListener(
    "change",
    function(){

      currentPage = 1;

      loadAttendance();

    }
  );





async function loadAttendance()
{

  const keyword =
    document.getElementById(
      "filter-keyword"
    ).value;


  const dateFrom =
    document.getElementById(
      "filter-date-from"
    ).value;


  const dateTo =
    document.getElementById(
      "filter-date-to"
    ).value;



  const params = new URLSearchParams({

    keyword,

    date_from: dateFrom,

    date_to: dateTo

  });



  const response = await fetch(
    "/api/attendance?" + params.toString()
  );


  const result = await response.json();



  if (!result.success) {

    alert(
      result.message || "Không tải được dữ liệu"
    );

    return;

  }



  attendanceData =
    result.data[0] ?? [];



  const summary =
    result.data[1]?.[0] ?? {};



  document.getElementById(
    "sum-total-attendance"
  ).innerText =
    summary.total ?? 0;



  document.getElementById(
    "sum-in"
  ).innerText =
    summary.total_in ?? 0;



  document.getElementById(
    "sum-out"
  ).innerText =
    summary.total_out ?? 0;



  renderAttendance();

}





function renderAttendance()
{

  const tbody =
    document.getElementById(
      "attendance-table-body"
    );


  tbody.innerHTML = "";



  const start =
    (currentPage - 1) * itemsPerPage;



  const rows =
    attendanceData.slice(
      start,
      start + itemsPerPage
    );



  if (!rows.length) {

    tbody.innerHTML = `

      <tr>

        <td
          colspan="6"
          class="admin-empty">

          Không có dữ liệu

        </td>

      </tr>

    `;


    renderPagination(0);

    return;

  }



  rows.forEach((item,index)=>{


    tbody.innerHTML += `

      <tr>
        <td class="text-muted cell-hide-mobile">${start + index + 1}</td>
        <td class="cell-title">${item.employee_name ?? ''}</td>
        <td>${item.check_in_at ?? '-'}</td>
        <td>${item.check_out_at ?? '-'}</td>
        <td class="text-end">${item.working_minutes ? item.working_minutes + ' phút' : '0 phút'}</td>
        <td>${item.status ?? ''}</td>
      </tr>

    `;


  });



  renderPagination(
    attendanceData.length
  );

}





function renderPagination(totalItems)
{

  const pagination =
    document.getElementById(
      "pagination"
    );


  pagination.innerHTML = "";



  const totalPages =
    Math.ceil(
      totalItems / itemsPerPage
    );



  for(
    let i = 1;
    i <= totalPages;
    i++
  )
  {


    const li =
      document.createElement(
        "li"
      );


    li.className =
      `page-item ${
        i === currentPage
        ? "active"
        : ""
      }`;



    li.innerHTML = `
      <a class="page-link" href="#">
        ${i}
      </a>
    `;



    li.addEventListener(
      "click",
      function(e)
      {

        e.preventDefault();


        currentPage = i;


        renderAttendance();

      }
    );



    pagination.appendChild(li);

  }

}





async function checkIn()
{

  const response =
    await fetch(
      "/api/attendance/in",
      {
        method: "POST"
      }
    );


  const result =
    await response.json();



  alert(
    result.message
  );



  loadAttendance();

}





async function checkOut()
{

  const response =
    await fetch(
      "/api/attendance/out",
      {
        method: "POST"
      }
    );


  const result =
    await response.json();



  alert(
    result.message
  );



  loadAttendance();

}


</script>