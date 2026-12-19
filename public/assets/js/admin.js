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

		const install = document.querySelector('.admin-install-app');

		if (!install) {
			return;
		}

		let deferredPrompt = null;

		// Chrome / Edge / Android: trình duyệt báo có thể cài -> hiện nút
		window.addEventListener('beforeinstallprompt', (event) => {
			event.preventDefault();
			deferredPrompt = event;
			install.hidden = false;
		});

		install.addEventListener('click', async () => {
			if (!deferredPrompt) {
				return;
			}

			deferredPrompt.prompt();
			await deferredPrompt.userChoice;
			deferredPrompt = null;
			install.hidden = true;
		});

		window.addEventListener('appinstalled', () => {
			deferredPrompt = null;
			install.hidden = true;
		});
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
