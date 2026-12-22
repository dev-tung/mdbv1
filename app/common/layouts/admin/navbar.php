<?php
/**
 * Sidebar quản trị.
 * - Desktop (>= lg): cố định bên trái.
 * - Mobile / tablet: offcanvas, mở bằng nút menu trên topbar.
 *
 * match: đường dẫn để đánh dấu active; kết thúc bằng '*' là so khớp tiền tố.
 */

$adminIcons = [
	'box' => '<path d="M21 8 12 3 3 8v8l9 5 9-5V8Z"/><path d="m3 8 9 5 9-5"/><path d="M12 13v8"/>',
	'plus' => '<circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/>',
	'refresh' => '<path d="M3 12a9 9 0 0 1 15.5-6.2L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-15.5 6.2L3 16"/><path d="M3 21v-5h5"/>',
	'truck' => '<path d="M3 6h11v10H3z"/><path d="M14 9h4l3 3v4h-7"/><circle cx="7" cy="17.5" r="1.5"/><circle cx="17" cy="17.5" r="1.5"/>',
	'cart' => '<circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M3 4h2l2.4 11h11.2L21 7H6.2"/>',
	'receipt' => '<path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6"/>',
	'globe' => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9S14.5 18.3 12 21c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3Z"/>',
	'users' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.4 3.2-5.5 6.5-5.5s5.9 2.1 6.5 5.5"/><path d="M16 4.5a3.5 3.5 0 0 1 0 7M18 14.8c1.9.7 3.1 2.6 3.5 5.2"/>',
	'chart' => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/>',
	'layers' => '<path d="m12 3 9 5-9 5-9-5 9-5Z"/><path d="m3 13 9 5 9-5"/>',
	'user-check' => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.4 3.2-5.5 6.5-5.5s5.9 2.1 6.5 5.5"/><path d="m16 11 2 2 4-4"/>',
	'percent' => '<path d="M19 5 5 19"/><circle cx="7" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/>',
	'book' => '<path d="M4 4.5A1.5 1.5 0 0 1 5.5 3H20v15H5.5A1.5 1.5 0 0 0 4 19.5v-15Z"/><path d="M4 19.5A1.5 1.5 0 0 0 5.5 21H20"/>',
	'graduation' => '<path d="m2 9 10-5 10 5-10 5L2 9Z"/><path d="M6 11v5c0 1.5 2.7 3 6 3s6-1.5 6-3v-5"/>',
	'id-card' => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.5-1.4 1.6-2 3-2s2.5.6 3 2M15 10h3M15 13h3"/>',
	'clock' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
	'chat' => '<path d="M4 5h16v11H10l-5 4v-4H4V5Z"/><path d="M8 9h8M8 12h5"/>',
	'logout' => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 17l-5-5 5-5"/><path d="M5 12h11"/>',
	'menu' => '<path d="M4 6h16M4 12h16M4 18h16"/>',
	'download' => '<path d="M12 4v11"/><path d="m7 10 5 5 5-5"/><path d="M5 20h14"/>',
];

$adminMenu = [
	'Bán hàng' => [
		['label' => 'Đơn hàng', 'url' => '/admin/orders', 'icon' => 'receipt', 'match' => ['/admin/orders', '/admin/orders/edit/*']],
		['label' => 'Tạo đơn hàng', 'url' => '/admin/orders/create', 'icon' => 'plus', 'match' => ['/admin/orders/create']],
		['label' => 'Đơn hàng online', 'url' => '/admin/online-orders', 'icon' => 'globe', 'match' => ['/admin/online-orders', '/admin/online-orders/*']],
		['label' => 'Khách hàng', 'url' => '/admin/customers', 'icon' => 'users', 'match' => ['/admin/customers', '/admin/customers/*']],
	],
	'Kho hàng' => [
		['label' => 'Sản phẩm', 'url' => '/admin/products', 'icon' => 'box', 'match' => ['/admin/products', '/admin/products/edit/*']],
		['label' => 'Thêm sản phẩm', 'url' => '/admin/products/create', 'icon' => 'plus', 'match' => ['/admin/products/create']],
		['label' => 'Phiếu mua hàng', 'url' => '/admin/purchases', 'icon' => 'cart', 'match' => ['/admin/purchases', '/admin/purchases/*']],
		['label' => 'Nhà cung cấp', 'url' => '/admin/suppliers', 'icon' => 'truck', 'match' => ['/admin/suppliers', '/admin/suppliers/*']],
		['label' => 'Đức An Sports', 'url' => '/job/ducan/list', 'icon' => 'refresh', 'match' => ['/job/ducan/*']],
	],
	'Báo cáo' => [
		['label' => 'Doanh thu', 'url' => '/admin/revenue', 'icon' => 'chart', 'match' => ['/admin/revenue']],
		['label' => 'Tồn kho', 'url' => '/admin/inventory', 'icon' => 'layers', 'match' => ['/admin/inventory']],
		['label' => 'Khách mua hàng', 'url' => '/admin/buyer', 'icon' => 'user-check', 'match' => ['/admin/buyer']],
		['label' => 'Thuế GTGT', 'url' => '/admin/vat', 'icon' => 'percent', 'match' => ['/admin/vat', '/admin/vat/*']],
	],
	'E-learning' => [
		['label' => 'Bài học', 'url' => '/admin/learning', 'icon' => 'book', 'match' => ['/admin/learning?tab=lessons', '/admin/learning/*']],
		['label' => 'Học viên', 'url' => '/admin/learning?tab=students', 'icon' => 'graduation', 'match' => ['/admin/learning?tab=students']],
	],
	'Nhân sự' => [
		['label' => 'Nhân viên', 'url' => '/admin/employees', 'icon' => 'id-card', 'match' => ['/admin/employees', '/admin/employees/*']],
		['label' => 'Chấm công', 'url' => '/admin/attendance', 'icon' => 'clock', 'match' => ['/admin/attendance']],
	],
	'Công cụ' => [
		['label' => 'Trợ lý AI', 'url' => '/admin/ai/chat', 'icon' => 'chat', 'match' => ['/admin/ai/chat']],
	],
];

$adminPath = rtrim(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/', '/') ?: '/';
$adminTab = $_GET['tab'] ?? 'lessons';

$adminIsActive = static function (array $patterns) use ($adminPath, $adminTab): bool {
	foreach ($patterns as $pattern) {
		[$path, $query] = array_pad(explode('?tab=', $pattern, 2), 2, null);

		if ($query !== null) {
			if ($adminPath === $path && $adminTab === $query) {
				return true;
			}

			continue;
		}

		if (str_ends_with($path, '/*')) {
			if (str_starts_with($adminPath, substr($path, 0, -1))) {
				return true;
			}

			continue;
		}

		if ($adminPath === $path) {
			return true;
		}
	}

	return false;
};

$adminIcon = static fn (string $name): string => '<svg viewBox="0 0 24 24" aria-hidden="true">' . ($adminIcons[$name] ?? '') . '</svg>';
?>

<aside
	class="admin-sidebar offcanvas-lg offcanvas-start"
	id="adminSidebar"
	tabindex="-1"
	aria-label="Menu quản trị"
>
	<div class="offcanvas-body">
		<div class="d-flex align-items-center">
			<a class="admin-sidebar-brand flex-grow-1" href="<?= route('/admin/orders') ?>">
				<span class="admin-brand-text">
					Manh Dung Sports
					<small>Quản trị</small>
				</span>
			</a>
			<button
				type="button"
				class="btn-close admin-sidebar-close d-lg-none me-3"
				data-bs-dismiss="offcanvas"
				data-bs-target="#adminSidebar"
				aria-label="Đóng menu"
			></button>
		</div>

		<nav class="admin-nav">
			<?php foreach ($adminMenu as $section => $items): ?>
				<div class="admin-nav-section">
					<p class="admin-nav-heading"><?= $section ?></p>
					<?php foreach ($items as $item): ?>
						<?php $active = $adminIsActive($item['match']); ?>
						<a
							class="admin-nav-link <?= $active ? 'active' : '' ?>"
							href="<?= route($item['url']) ?>"
							<?= $active ? 'aria-current="page"' : '' ?>
						>
							<?= $adminIcon($item['icon']) ?>
							<span><?= $item['label'] ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endforeach; ?>
		</nav>

		<div class="admin-sidebar-footer">
			<!-- Chỉ hiện khi trình duyệt cho phép cài PWA (xem admin.js) -->
			<button type="button" class="admin-nav-link admin-install-app" hidden>
				<?= $adminIcon('download') ?>
				<span>Cài ứng dụng</span>
			</button>
			<a
				class="admin-nav-link"
				href="<?= route('/admin/logout') ?>"
				onclick="return confirm('Bạn có chắc muốn đăng xuất không?');"
			>
				<?= $adminIcon('logout') ?>
				<span>Đăng xuất</span>
			</a>
		</div>
	</div>
</aside>

<div class="admin-main">

	<header class="admin-topbar d-lg-none">
		<button
			type="button"
			class="admin-menu-toggle"
			data-bs-toggle="offcanvas"
			data-bs-target="#adminSidebar"
			aria-controls="adminSidebar"
			aria-label="Mở menu quản trị"
		>
			<?= $adminIcon('menu') ?>
		</button>

		<a class="admin-sidebar-brand" href="<?= route('/admin/orders') ?>">
			Manh Dung Sports
		</a>

		<a
			class="admin-topbar-logout"
			href="<?= route('/admin/logout') ?>"
			onclick="return confirm('Bạn có chắc muốn đăng xuất không?');"
			aria-label="Đăng xuất"
		>
			<?= $adminIcon('logout') ?>
		</a>
	</header>
