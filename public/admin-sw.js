/* =================================================
   SERVICE WORKER - PWA QUẢN TRỊ (scope: /admin/)
   - Trang HTML: luôn lấy từ mạng (dữ liệu quản trị phải mới + cần đăng nhập),
     mất mạng thì hiện trang offline.
   - CSS / JS / ảnh tĩnh: stale-while-revalidate để mở app nhanh.
   - API, POST...: không đụng tới, đi thẳng ra mạng.
   Đổi VERSION mỗi khi sửa file này hoặc danh sách PRECACHE.
================================================= */

const VERSION = 'v1';
const CACHE = `mds-admin-${VERSION}`;
const OFFLINE_URL = '/admin-offline.html';

const PRECACHE = [
	OFFLINE_URL,
	'/assets/css/bootstrap.css',
	'/assets/css/brand.css',
	'/assets/css/admin.css',
	'/assets/js/admin.js',
	'/assets/image/pwa/icon-192.png',
];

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

async function staleWhileRevalidate(event) {
	const cache = await caches.open(CACHE);
	const cached = await cache.match(event.request);

	const network = fetch(event.request)
		.then((response) => {
			if (response.ok || response.type === 'opaque') {
				cache.put(event.request, response.clone());
			}

			return response;
		})
		.catch(() => cached || Response.error());

	if (cached) {
		event.waitUntil(network);

		return cached;
	}

	return network;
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
		event.respondWith(staleWhileRevalidate(event));
	}
});
