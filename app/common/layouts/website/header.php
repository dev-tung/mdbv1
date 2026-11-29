<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="<?= asset('css/bootstrap.css') ?>">
        <link rel="stylesheet" href="<?= asset('css/brand.css') ?>">
</head>

<body class="bg-body-tertiary">

<header class="border-bottom brand-header sticky-top" style="z-index: 1020;">

    <div class="container">

        <nav class="navbar navbar-expand-lg navbar-light py-2">

            <!-- Logo & Brand -->
            <a class="navbar-brand fw-bold me-4 d-flex align-items-center" href="<?= route() ?>" style="font-size: 1.1rem;">
                <img width="32" height="32" src="<?= asset('image/shuttlecock.png') ?>" alt="Manh Dung Sports" style="margin-right: 8px;">
                <span style="background: var(--brand-gradient); background-clip: text; -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Manh Dung Sports</span>
            </a>

            <!-- Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Toggle menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">

                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <li class="nav-item">
                        <a class="nav-link <?= active_menu_exact('/') ?>" href="<?= route() ?>">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= active_menu('product') ?>" href="<?= route('product') ?>">Sản phẩm</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= active_menu('string') ?>" href="<?= route('string') ?>">Căng cước</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= active_menu('hoc-truc-tuyen') ?>" href="<?= route('hoc-truc-tuyen') ?>">Học trực tuyến</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= active_menu('affiliate') ?>" href="<?= route('affiliate') ?>">CTV</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= active_menu('career') ?>" href="<?= route('career') ?>">Tuyển dụng</a>
                    </li>

                </ul>

                <!-- SEARCH -->
                <form class="d-flex flex-grow-1 mx-lg-3 mb-3 mb-lg-0" method="get" action="<?= route('product') ?>" style="max-width: 400px;">
                    <div class="input-group rounded-pill border border-2" style="border-color: #69a84f !important; overflow: hidden;">
                        <input
                            class="form-control border-0 shadow-none ps-3"
                            type="search"
                            name="keyword"
                            placeholder="Tìm sản phẩm..."
                            value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>"
                            style="font-size: 0.95rem;"
                        >
                        <button class="btn btn-sm d-flex align-items-center justify-content-center px-3 py-0" type="submit" style="background-color: #69a84f; color: white; border: none;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"/>
                                <path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- ACTIONS -->
                <div class="d-flex gap-2 align-items-center">
                    <a href="/cart" class="btn btn-success btn-sm d-flex align-items-center justify-content-center gap-2 px-3" style="border-radius: 50px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="flex-shrink-0" aria-hidden="true">
                            <path d="M3 4h2l2.2 10h10.5l2-7H6"/>
                            <circle cx="9" cy="19" r="1"/>
                            <circle cx="17" cy="19" r="1"/>
                        </svg>
                        <span class="visually-hidden">Giỏ hàng: </span><span id="cart-count" class="fw-bold lh-1">0</span>
                    </a>
                </div>

            </div>

        </nav>

    </div>

</header>

<script>
(() => {
    try {
        const cart = JSON.parse(localStorage.getItem('cart') || '[]');
        const count = Array.isArray(cart)
            ? cart.reduce((total, item) => total + Math.max(0, Number(item.quantity || 0)), 0)
            : 0;
        const indicator = document.getElementById('cart-count');
        if (indicator) indicator.textContent = String(count);
    } catch (error) {
        console.error('Không thể đọc số lượng sản phẩm trong giỏ.', error);
    }
})();
</script>