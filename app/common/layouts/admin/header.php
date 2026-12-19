<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#1d2f17">
    <title>Quản trị · Manh Dung Sports</title>
    <link rel="icon" type="image/png" href="<?= asset('image/mdsport-avatar.png') ?>">
    <link rel="apple-touch-icon" href="<?= asset('image/pwa/icon-180.png') ?>">

    <!-- PWA: cài trang quản trị lên màn hình chính như một ứng dụng -->
    <link rel="manifest" href="/admin.webmanifest">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="MDS Admin">

    <link rel="stylesheet" href="<?= asset('css/bootstrap.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/brand.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
</head>

<body class="admin-body">

<?php if ($menu): ?>
<div class="admin-shell">
	<?php require PATH_ROOT . '/app/common/layouts/admin/navbar.php'; ?>
	<main class="admin-content">
<?php endif; ?>
