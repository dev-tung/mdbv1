/* =================================================
   ADMIN SHELL
   - Gắn data-label cho ô của bảng .table-stack để hiển thị dạng thẻ trên mobile.
   - Thu gọn .admin-filters trên mobile: chỉ hiện ô tìm kiếm + nút "Lọc".
   - Đóng menu offcanvas khi chuyển sang desktop.
   - PWA: đăng ký service worker + nút "Cài ứng dụng".
================================================= */

(function () {
	const FILTER_ICON =
		'<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16l-6 7.5V19l-4 1.5v-8L4 5Z"/></svg>';

	// Icon "Chia sẻ" của Safari iOS
	const SHARE_ICON =
		'<svg class="admin-install-share" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12M8 7l4-4 4 4"/><path d="M8 10H6v10h12V10h-2"/></svg>';

	function labelTable(table) {
		const headers = Array.from(table.querySelectorAll(':scope > thead > tr:last-child > th'));

		if (!headers.length) {
			return;
		}

		const labels = headers.map((th) => th.dataset.label ?? th.textContent.trim());

		table.querySelectorAll(':scope > tbody > tr').forEach((row) => {
			let column = 0;

			Array.from(row.children).forEach((cell) => {
				const label = labels[column];

				if (label && !cell.hasAttribute('data-label') && !cell.hasAttribute('colspan')) {
					cell.setAttribute('data-label', label);
				}

				column += Number(cell.getAttribute('colspan') || 1);
			});
		});
	}

	function labelTables() {
		document.querySelectorAll('.admin-content table.table-stack').forEach(labelTable);
	}

	function findPrimaryFilter(filters) {
		const items = Array.from(filters.children);

		return (
			items.find((item) => item.matches('.admin-search, input[type="search"]')) ||
			items.find((item) => item.querySelector('input[type="search"]')) ||
			items[0]
		);
	}

	function collapseFilters(filters) {
		const primary = findPrimaryFilter(filters);
		const others = Array.from(filters.children).filter((item) => item !== primary);

		// Ít ô lọc thì không cần thu gọn
		if (!primary || others.length < 2) {
			return;
		}

		const bar = document.createElement('div');
		bar.className = 'admin-filter-bar';

		const toggle = document.createElement('button');
		toggle.type = 'button';
		toggle.className = 'btn btn-outline-secondary admin-filter-toggle';
		toggle.setAttribute('aria-expanded', 'false');
		toggle.innerHTML = `${FILTER_ICON}<span>Lọc</span><span class="admin-filter-count"></span>`;

		filters.insertBefore(bar, primary);
		bar.append(primary, toggle);
		filters.classList.add('admin-filters--collapsible');

		const count = toggle.querySelector('.admin-filter-count');

		// Số bộ lọc đang áp dụng (không tính ô tìm kiếm và giá trị mặc định của select)
		const updateCount = () => {
			const active = others
				.flatMap((item) => (item.matches('input, select') ? [item] : Array.from(item.querySelectorAll('input, select'))))
				.filter((field) => {
					if (field.type === 'button' || field.type === 'submit' || field.style.display === 'none') {
						return false;
					}

					if (field.tagName === 'SELECT') {
						return field.value !== '' && field.value !== field.options[0]?.value;
					}

					return field.value.trim() !== '';
				}).length;

			count.textContent = active ? String(active) : '';
		};

		toggle.addEventListener('click', () => {
			const open = filters.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', String(open));
		});

		filters.addEventListener('input', updateCount);
		filters.addEventListener('change', updateCount);
		window.addEventListener('load', updateCount);
		updateCount();
	}

	function initPwa() {
		if ('serviceWorker' in navigator) {
			// Máy đã có service worker cũ -> khi bản mới tiếp quản thì tải lại 1 lần để nhận CSS/JS mới
			const hadController = Boolean(navigator.serviceWorker.controller);
			let reloaded = false;

			navigator.serviceWorker.addEventListener('controllerchange', () => {
				if (hadController && !reloaded) {
					reloaded = true;
					window.location.reload();
				}
			});

			navigator.serviceWorker
				.register('/admin-sw.js', { scope: '/admin/', updateViaCache: 'none' })
				.catch(() => {});
		}

		const installButton = document.querySelector('.admin-install-app');
		const standalone =
			window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

		// Đang mở trong app đã cài -> không cần mời cài nữa
		if (standalone) {
			return;
		}

		const isIos =
			/iphone|ipad|ipod/i.test(navigator.userAgent) ||
			(navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
		const isMobile = isIos || window.matchMedia('(pointer: coarse)').matches;

		let deferredPrompt = null;
		let banner = null;

		const hideInstall = () => {
			deferredPrompt = null;

			if (installButton) {
				installButton.hidden = true;
			}

			banner?.remove();
			banner = null;
		};

		const install = async () => {
			if (!deferredPrompt) {
				return;
			}

			deferredPrompt.prompt();
			const { outcome } = await deferredPrompt.userChoice;

			if (outcome !== 'accepted') {
				dismissBanner();
			}

			hideInstall();
		};

		// Banner mời cài: chỉ trên điện thoại, bấm "Để sau" thì ẩn trong 7 ngày
		const DISMISS_KEY = 'mds-admin-install-dismissed';
		const DISMISS_DAYS = 7;

		function bannerDismissed() {
			const at = Number(localStorage.getItem(DISMISS_KEY) || 0);

			return Date.now() - at < DISMISS_DAYS * 24 * 60 * 60 * 1000;
		}

		function dismissBanner() {
			localStorage.setItem(DISMISS_KEY, String(Date.now()));
			banner?.remove();
			banner = null;
		}

		function showBanner() {
			if (banner || !isMobile || bannerDismissed()) {
				return;
			}

			banner = document.createElement('div');
			banner.className = 'admin-install-banner';
			banner.setAttribute('role', 'dialog');
			banner.setAttribute('aria-label', 'Cài ứng dụng quản trị');

			const text = isIos
				? `Nhấn <b>Chia sẻ</b> ${SHARE_ICON} rồi chọn <b>Thêm vào MH chính</b>.`
				: 'Cài lên màn hình chính để mở nhanh như ứng dụng.';

			banner.innerHTML = `
				<img src="/assets/image/pwa/icon-192.png" alt="">
				<div class="admin-install-banner-text">
					<strong>Cài app MDS Admin</strong>
					<span>${text}</span>
				</div>
				<div class="admin-install-banner-actions">
					${isIos ? '' : '<button type="button" class="btn btn-sm btn-primary" data-install>Cài đặt</button>'}
					<button type="button" class="btn btn-sm btn-link" data-dismiss>Để sau</button>
				</div>
			`;

			banner.querySelector('[data-install]')?.addEventListener('click', install);
			banner.querySelector('[data-dismiss]').addEventListener('click', dismissBanner);
			document.body.append(banner);
		}

		// Chrome / Edge / Android: trình duyệt báo có thể cài -> hiện nút + banner
		window.addEventListener('beforeinstallprompt', (event) => {
			event.preventDefault();
			deferredPrompt = event;

			if (installButton) {
				installButton.hidden = false;
			}

			showBanner();
		});

		installButton?.addEventListener('click', install);
		window.addEventListener('appinstalled', hideInstall);

		// iOS không có beforeinstallprompt -> hiện hướng dẫn thêm vào màn hình chính
		if (isIos) {
			showBanner();
		}
	}

	function init() {
		initPwa();

		document.querySelectorAll('.admin-content .admin-filters').forEach(collapseFilters);

		const content = document.querySelector('.admin-content');

		if (content) {
			labelTables();

			// Bảng / tbody thường được render lại bằng JS sau khi gọi API
			let scheduled = false;

			new MutationObserver(() => {
				if (scheduled) {
					return;
				}

				scheduled = true;

				requestAnimationFrame(() => {
					scheduled = false;
					labelTables();
				});
			}).observe(content, {
				childList: true,
				subtree: true,
			});
		}

		const sidebar = document.getElementById('adminSidebar');
		const desktop = window.matchMedia('(min-width: 992px)');

		desktop.addEventListener('change', (event) => {
			if (event.matches && sidebar && window.bootstrap) {
				window.bootstrap.Offcanvas.getInstance(sidebar)?.hide();
			}
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
