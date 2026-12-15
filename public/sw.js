
const CACHE_NAME = 'webgis-irigasi-v5';

const OFFLINE_URL = '/offline.html';

// ==========================================
// CACHE KEYS HALAMAN
// ==========================================

// Dashboard.
const DASHBOARD_CACHE_KEY = new URL(
    '/__pwa_dashboard_cache__',
    self.location.origin
).href;

// Daftar Survei.
const SURVEY_INDEX_CACHE_KEY = new URL(
    '/__pwa_survey_index_cache__',
    self.location.origin
).href;

// Tambah Survei.
const SURVEY_CREATE_CACHE_KEY = new URL(
    '/__pwa_survey_create_cache__',
    self.location.origin
).href;

// Home.
const HOME_CACHE_KEY = new URL(
    '/__pwa_home_cache__',
    self.location.origin
).href;

// Login.
const LOGIN_CACHE_KEY = new URL(
    '/__pwa_login_cache__',
    self.location.origin
).href;

// Pelaporan Kerusakan.
const DAMAGE_REPORT_CACHE_KEY = new URL(
    '/__pwa_damage_report_cache__',
    self.location.origin
).href;

// ==========================================
// ASET STATIS LOKAL
// ==========================================

const STATIC_PATHS = [
    '/build/',
    '/assets/',
    '/icons/',
    '/fonts/',
    '/manifest.webmanifest',
    '/favicon.ico'
];

// ==========================================
// DOMAIN EKSTERNAL
// SESUAI DASHBOARD-STATIC-LAYOUT
// ==========================================

const EXTERNAL_STATIC_HOSTS = [
    'cdn.jsdelivr.net',
    'code.jquery.com',
    'cdn.datatables.net',
    'js.arcgis.com'
];

// ==========================================
// INSTALL
// ==========================================

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll([
                OFFLINE_URL,
                '/icons/icon-192.png',
                '/icons/icon-512.png',
                '/manifest.webmanifest'
            ]))
            .then(() => self.skipWaiting())
    );
});

// ==========================================
// ACTIVATE
// ==========================================

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys()
            .then(keys => Promise.all(
                keys
                    .filter(key =>
                        key.startsWith('webgis-irigasi-')
                    )
                    .filter(key => key !== CACHE_NAME)
                    .map(key => caches.delete(key))
            ))
            .then(() => self.clients.claim())
    );
});

// ==========================================
// FETCH
// ==========================================

self.addEventListener('fetch', event => {
    const request = event.request;
    const url = new URL(request.url);

    const isSameOrigin =
        url.origin === self.location.origin;

    const isExternalStatic =
        EXTERNAL_STATIC_HOSTS.includes(url.hostname);

    // Abaikan domain eksternal yang tidak dikenal.
    if (!isSameOrigin && !isExternalStatic) {
        return;
    }

    // ======================================
    // REQUEST SELAIN GET
    // ======================================

    if (request.method !== 'GET') {

        // Request non-GET hanya untuk Laravel.
        if (!isSameOrigin) {
            return;
        }

        // ==================================
        // LOGIN
        // ==================================

        if (
            request.method === 'POST' &&
            url.pathname === '/login'
        ) {
            event.respondWith(
                (async () => {
                    const response = await fetch(request.clone());

                    const contentType =
                        response.headers.get('content-type') || '';

                    // Perbarui cache login jika server
                    // mengembalikan halaman HTML.
                    if (
                        contentType.includes('text/html') &&
                        response.status >= 400
                    ) {
                        const cache = await caches.open(CACHE_NAME);

                        await cache.put(
                            LOGIN_CACHE_KEY,
                            response.clone()
                        );
                    }

                    // Jika login berhasil, hapus halaman login lama.
                    if (response.ok || response.redirected) {
                        const cache = await caches.open(CACHE_NAME);

                        await cache.delete(LOGIN_CACHE_KEY);
                    }

                    return response;
                })()
            );

            return;
        }

        // ==================================
        // LOGOUT
        // ==================================

        if (
            request.method === 'POST' &&
            url.pathname.endsWith('/logout')
        ) {
            event.respondWith(
                (async () => {
                    const response = await fetch(request.clone());

                    if (response.ok || response.redirected) {
                        const cache = await caches.open(CACHE_NAME);

                        await Promise.all([
                            cache.delete(DASHBOARD_CACHE_KEY),
                            cache.delete(SURVEY_INDEX_CACHE_KEY),
                            cache.delete(SURVEY_CREATE_CACHE_KEY),
                            cache.delete(HOME_CACHE_KEY),
                            cache.delete(LOGIN_CACHE_KEY),
                            cache.delete(DAMAGE_REPORT_CACHE_KEY)
                        ]);
                    }

                    return response;
                })()
            );
        }

        return;
    }

    // ======================================
    // NAVIGATION
    // ======================================

    if (request.mode === 'navigate' && isSameOrigin) {

        const path = url.pathname;

        // Identifikasi halaman.
        const isDashboard =
            path === '/dashboard' ||
            path === '/dashboard/';

        const isSurveyIndex =
            path === '/survey' ||
            path === '/survey/';

        const isSurveyCreate =
            path === '/survey/create';

        const isHome =
            path === '/';

        const isLogin =
            path === '/login' ||
            path === '/login/';

        const isDamageReport =
            path === '/pelaporan-kerusakan' ||
            path === '/pelaporan-kerusakan/';

        // Tentukan cache berdasarkan halaman.
        let pageCacheKey = null;

        if (isDashboard) {
            pageCacheKey = DASHBOARD_CACHE_KEY;
        } else if (isSurveyIndex) {
            pageCacheKey = SURVEY_INDEX_CACHE_KEY;
        } else if (isSurveyCreate) {
            pageCacheKey = SURVEY_CREATE_CACHE_KEY;
        } else if (isHome) {
            pageCacheKey = HOME_CACHE_KEY;
        } else if (isLogin) {
            pageCacheKey = LOGIN_CACHE_KEY;
        } else if (isDamageReport) {
            pageCacheKey = DAMAGE_REPORT_CACHE_KEY;
        }

        event.respondWith(
            (async () => {

                try {
                    // Network First.
                    const response = await fetch(request);

                    const contentType =
                        response.headers.get('content-type') || '';

                    const isValidHtml =
                        response.ok &&
                        !response.redirected &&
                        contentType.includes('text/html');

                    // Simpan halaman yang berhasil dimuat.
                    if (pageCacheKey && isValidHtml) {
                        const cache = await caches.open(CACHE_NAME);

                        await cache.put(
                            pageCacheKey,
                            response.clone()
                        );
                    }

                    return response;

                } catch (error) {

                    // ==================================
                    // OFFLINE: HALAMAN TERAKHIR
                    // ==================================

                    if (pageCacheKey) {
                        const cachedPage = await caches.match(
                            pageCacheKey
                        );

                        if (cachedPage) {
                            return cachedPage;
                        }
                    }

                    // ==================================
                    // OFFLINE: FALLBACK
                    // ==================================

                    const offlinePage = await caches.match(
                        OFFLINE_URL
                    );

                    return offlinePage || new Response(
                        'Anda sedang offline.',
                        {
                            status: 503,
                            headers: {
                                'Content-Type': 'text/plain'
                            }
                        }
                    );
                }
            })()
        );

        return;
    }

    // ======================================
    // CACHE ASET STATIS
    // ======================================

    const isLocalStaticAsset =
        isSameOrigin &&
        STATIC_PATHS.some(path =>
            url.pathname.startsWith(path)
        );

    if (!isLocalStaticAsset && !isExternalStatic) {
        return;
    }

    event.respondWith(
        (async () => {

            // Cache First.
            const cachedResponse = await caches.match(request);

            if (cachedResponse) {
                return cachedResponse;
            }

            try {
                const response = await fetch(request);

                // Simpan aset lokal, CORS, dan opaque.
                if (
                    response.ok ||
                    response.type === 'opaque'
                ) {
                    try {
                        const cache = await caches.open(CACHE_NAME);

                        await cache.put(
                            request,
                            response.clone()
                        );
                    } catch (cacheError) {
                        console.warn(
                            'Aset tidak dapat dimasukkan ke cache:',
                            request.url,
                            cacheError
                        );
                    }
                }

                return response;

            } catch (error) {

                return new Response(
                    'Aset tidak tersedia saat offline.',
                    {
                        status: 503,
                        headers: {
                            'Content-Type': 'text/plain'
                        }
                    }
                );
            }
        })()
    );
});
