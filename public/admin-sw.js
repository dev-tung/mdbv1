/* =================================================
   SERVICE WORKER - PWA QUẢN TRỊ (scope: /admin/)
   - Trang HTML: luôn lấy từ mạng (dữ liệu quản trị phải mới + cần đăng nhập),
     mất mạng thì hiện trang offline.
   - CSS / JS / ảnh tĩnh: network-first, chỉ dùng bản cache khi mất mạng
     -> sửa CSS/JS là thấy ngay, không bị kẹt bản cũ.
   - API, POST...: không đụng tới, đi thẳng ra mạng.
   Đổi VERSION mỗi khi sửa file này hoặc danh sách PRECACHE
   (cache của version cũ sẽ tự bị xoá).
================================================= */

const VERSION = 'v3';
const CACHE = `mds-admin-${VERSION}`;
const OFFLINE_URL = '/admin-offline.html';

const PRECACHE = [OFFLINE_URL, '/assets/image/pwa/icon-192.png'];

const STATIC_HOSTS = ['cdn.jsdelivr.net'];

self.addEventListener('install', (event) => {
	event.waitUntil(
		caches
			.open(CACHE)
			.then((cache) => cache.addAll(PRECACHE))
			.then(() => self.skipWaiting())
	);
});

self.addEventListener('activate', (event) => {
	event.waitUntil(
		caches
			.keys()
			.then((keys) =>
				Promise.all(
					keys
						.filter((key) => key.startsWith('mds-admin-') && key !== CACHE)
						.map((key) => caches.delete(key))
				)
			)
			.then(() => self.clients.claim())
	);
});

function isStaticAsset(url) {
	if (url.origin === self.location.origin) {
		return url.pathname.startsWith('/assets/');
	}

	return STATIC_HOSTS.includes(url.hostname);
}

async function networkFirst(request) {
	const cache = await caches.open(CACHE);

	try {
		// no-cache: luôn hỏi lại server (304 nếu chưa đổi), tránh lấy file JS import cũ từ cache HTTP
		const response = await fetch(request, { cache: 'no-cache' });

		if (response.ok || response.type === 'opaque') {
			cache.put(request, response.clone());
		}

		return response;
	} catch (error) {
		return (await cache.match(request)) || Response.error();
	}
}

async function networkWithOfflineFallback(request) {
	try {
		return await fetch(request);
	} catch (error) {
		const cache = await caches.open(CACHE);

		return (await cache.match(OFFLINE_URL)) || Response.error();
	}
}

self.addEventListener('fetch', (event) => {
	const { request } = event;

	if (request.method !== 'GET') {
		return;
	}

	if (request.mode === 'navigate') {
		event.respondWith(networkWithOfflineFallback(request));

		return;
	}

	const url = new URL(request.url);

	if (isStaticAsset(url)) {
		event.respondWith(networkFirst(request));
	}
});
