<main class="admin-login">
    <div class="admin-login-card">
        <h1 class="h4 fw-bold text-center mb-1">Đăng nhập quản trị</h1>
        <p class="text-muted text-center small mb-4">Manh Dung Sports</p>

        <div id="login-error" class="alert alert-danger py-2 small d-none" role="alert"></div>

        <form id="login-form">
            <div class="mb-3">
                <label for="username" class="form-label fw-semibold small">Tên đăng nhập</label>
                <input type="text" class="form-control" id="username" placeholder="Nhập tên đăng nhập" autocomplete="username" autocapitalize="none" required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label fw-semibold small">Mật khẩu</label>
                <input type="password" class="form-control" id="password" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Đăng nhập</button>
        </form>
    </div>
</main>

<script>
document.getElementById("login-form").addEventListener("submit", async function(e){
    e.preventDefault();

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;
    const errorBox = document.getElementById("login-error");
    const submit = this.querySelector('button[type="submit"]');

    const showError = (message) => {
        errorBox.textContent = message;
        errorBox.classList.remove("d-none");
    };

    errorBox.classList.add("d-none");
    submit.disabled = true;

    try {
        const response = await fetch("/api/admin/login", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: new URLSearchParams({ username: username, password: password })
        });

        const result = await response.json();

        if(result.success){
            // Login thành công → redirect về trang chính
            window.location.href = "/admin/orders";
            return;
        }

        showError(result.message || "Đăng nhập không thành công.");
    } catch(err){
        console.error(err);
        showError("Có lỗi xảy ra, vui lòng thử lại.");
    }

    submit.disabled = false;
});
</script>
