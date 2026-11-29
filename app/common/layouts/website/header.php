<?php
$headerLearningAccount = \App\Website\Services\LearningSession::account();
$headerLearningCsrf = $headerLearningAccount ? \App\Website\Services\LearningSession::csrfToken() : null;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <link rel="stylesheet" href="<?= asset('css/bootstrap.css') ?>">
        <link rel="stylesheet" href="<?= asset('css/brand.css') ?>?v=20261129-3">
</head>

<body class="bg-body-tertiary">

<header class="brand-header sticky-top">
    <nav class="navbar navbar-expand-lg py-0" aria-label="Menu chính">
        <div class="container site-header-grid">
            <a class="site-brand" href="<?= route() ?>">
                <span class="site-brand-logo">
                    <img width="34" height="34" src="<?= asset('image/shuttlecock.png') ?>" alt="">
                </span>
                <span>manhdungsports</span>
            </a>

            <form class="site-search" method="get" action="<?= route('product') ?>" role="search">
                <input class="form-control" type="search" name="keyword" aria-label="Tìm sản phẩm"
                    placeholder="Bạn tìm sản phẩm gì?" value="<?= htmlspecialchars($_GET['keyword'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <button type="submit" aria-label="Tìm kiếm">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/>
                    </svg>
                </button>
            </form>

            <a href="/cart" class="site-cart">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 4h2l2.2 10h10.5l2-7H6"/>
                    <circle cx="9" cy="19" r="1"/><circle cx="17" cy="19" r="1"/>
                </svg>
                <span class="site-cart-label" aria-hidden="true">Giỏ hàng</span>
                <span class="visually-hidden">Giỏ hàng: </span><span id="cart-count" class="fw-bold">0</span>
            </a>

            <div class="site-account">
                <?php if ($headerLearningAccount): ?>
                    <span class="site-account-name text-truncate" title="<?= htmlspecialchars($headerLearningAccount['name'], ENT_QUOTES, 'UTF-8') ?>">
                        Xin chào, <?= htmlspecialchars($headerLearningAccount['name'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                    <form method="post" action="/hoc-truc-tuyen/dang-xuat">
                        <input type="hidden" name="csrf" value="<?= htmlspecialchars($headerLearningCsrf, ENT_QUOTES, 'UTF-8') ?>">
                        <button class="site-account-link" type="submit">Đăng xuất</button>
                    </form>
                <?php else: ?>
                    <a class="site-account-link" href="/hoc-truc-tuyen/dang-nhap">Đăng nhập</a>
                    <a class="site-account-link site-account-register" href="/hoc-truc-tuyen/dang-ky">Đăng ký</a>
                <?php endif; ?>
            </div>

            <button class="navbar-toggler site-menu-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse site-navigation" id="mainNavbar">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= route() ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2h-4v-7H9v7H5a2 2 0 0 1-2-2z"/></svg>
                            Trang chủ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= route('product') ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 8h14l1 13H4L5 8z"/><path d="M9 8V6a3 3 0 0 1 6 0v2"/></svg>
                            Sản phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= route('string') ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><ellipse cx="14" cy="9" rx="6" ry="7" transform="rotate(35 14 9)"/><path d="m10 15-6 6m5-9 7-5m-5 9 7-5"/></svg>
                            Căng cước
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= route('hoc-truc-tuyen') ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="m10 8 5 3-5 3zM8 21h8m-4-3v3"/></svg>
                            Học trực tuyến
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= route('affiliate') ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3"/><path d="M3 20v-1a6 6 0 0 1 12 0v1M16 5a3 3 0 0 1 0 6m1 3a5 5 0 0 1 4 5v1"/></svg>
                            CTV
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= route('career') ?>">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12h18m-10 0v2h2v-2"/></svg>
                            Tuyển dụng
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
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