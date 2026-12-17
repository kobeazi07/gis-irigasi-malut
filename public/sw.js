
/* =========================================================
   WEBGIS IRIGASI MALUKU UTARA
   SERVICE WORKER VERSION 12

   Laravel + Blade + JavaScript + Vite + PWA
========================================================= */

// ==========================================
// 1. CONFIGURATION
// ==========================================

const CACHE_NAME = 'webgis-irigasi-malut-v12';
const CACHE_PREFIX = 'webgis-irigasi-malut-';

const OFFLINE_URL = '/offline.html';
const VITE_MANIFEST_URL = '/build/manifest.json';

// ==========================================
// 2. FIXED PAGE CACHE KEYS
// ==========================================

const DASHBOARD_CACHE_KEY = '/__pwa_dashboard_cache__';

const SURVEY_INDEX_CACHE_KEY = '/__pwa_survey_index_cache__';
const SURVEY_CREATE_CACHE_KEY = '/__pwa_survey_create_cache__';

const HOME_CACHE_KEY = '/__pwa_home_cache__';
const LOGIN_CACHE_KEY = '/__pwa_login_cache__';

const DAMAGE_REPORT_CACHE_KEY = '/__pwa_damage_report_cache__';

const P3A_INDEX_CACHE_KEY = '/__pwa_p3a_index_cache__';
const P3A_CREATE_CACHE_KEY = '/__pwa_p3a_create_cache__';

const ADMIN_MAPS_CACHE_KEY = '/__pwa_admin_maps_cache__';

const SHP_CACHE_KEY = '/__pwa_shp_cache__';
const ADD_SHP_CACHE_KEY = '/__pwa_add_shp_cache__';

const ADMIN_USERS_CACHE_KEY = '/__pwa_admin_users_cache__';
const ADD_USER_CACHE_KEY = '/__pwa_add_user_cache__';

const ADMIN_REPORTS_CACHE_KEY = '/__pwa_admin_reports_cache__';

const RESPONSE_REPORT_CACHE_KEY = '/__pwa_response_report_cache__';

// ==========================================
// 3. DYNAMIC CACHE PREFIXES
// ==========================================

const DYNAMIC_CACHE_PREFIXES = [
    '/__pwa_p3a_edit__/',
    '/__pwa_report_detail__/',
    '/__pwa_peta360_detail__/',
    '/__pwa_admin_user_edit__/',
    '/__pwa_survey_detail__/'
];

// ==========================================
// 4. STATIC ASSET PATHS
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
// 5. EXTERNAL STATIC HOSTS
// ==========================================

const EXTERNAL_STATIC_HOSTS = [
    'cdn.jsdelivr.net',
    'code.jquery.com',
    'cdn.datatables.net',
    'js.arcgis.com',
    'fonts.googleapis.com',
    'fonts.gstatic.com'
];

// ==========================================
// 6. ASSET DESTINATIONS
// ==========================================

const STATIC_DESTINATIONS = [
    'style',
    'script',
    'font',
    'image'
];

// ==========================================
// 7. PRIVATE CACHE KEYS
// ==========================================

const PRIVATE_CACHE_KEYS = [
    DASHBOARD_CACHE_KEY,

    SURVEY_INDEX_CACHE_KEY,
    SURVEY_CREATE_CACHE_KEY,

    DAMAGE_REPORT_CACHE_KEY,

    P3A_INDEX_CACHE_KEY,
    P3A_CREATE_CACHE_KEY,

    ADMIN_MAPS_CACHE_KEY,

    SHP_CACHE_KEY,
    ADD_SHP_CACHE_KEY,

    ADMIN_USERS_CACHE_KEY,
    ADD_USER_CACHE_KEY,

    ADMIN_REPORTS_CACHE_KEY,

    RESPONSE_REPORT_CACHE_KEY
];

// ==========================================
// 8. HELPER: CACHE URL
// ==========================================

function getCacheURL(path) {
    return new URL(path, self.location.origin).href;
}

// ==========================================
// 9. HELPER: NORMALIZE PATH
// ==========================================

function normalizePath(path) {
    let normalized = path.split('?')[0];

    if (normalized.length > 1) {
        normalized = normalized.replace(/\/+$/, '');
    }

    return normalized || '/';
}

// ==========================================
// 10. HELPER: DYNAMIC CACHE KEY
// ==========================================

function createDynamicCacheKey(type, path) {
    const normalized = normalizePath(path);

    return getCacheURL(
        `/__pwa_${type}__/${encodeURIComponent(normalized)}`
    );
}

// ==========================================
// 11. HELPER: PAGE CACHE ROUTING
// ==========================================

function getPageCacheKey(path) {
    const normalized = normalizePath(path);

    // ======================================
    // HOME
    // ======================================

    if (normalized === '/') {
        return getCacheURL(HOME_CACHE_KEY);
    }

    // ======================================
    // LOGIN
    // ======================================

    if (normalized === '/login') {
        return getCacheURL(LOGIN_CACHE_KEY);
    }

    // ======================================
    // DASHBOARD
    // ======================================

    if (normalized === '/dashboard') {
        return getCacheURL(DASHBOARD_CACHE_KEY);
    }

    // ======================================
    // SURVEY INDEX
    // ======================================

    if (normalized === '/survey') {
        return getCacheURL(SURVEY_INDEX_CACHE_KEY);
    }

    // ======================================
    // SURVEY CREATE
    // ======================================

    if (normalized === '/survey/create') {
        return getCacheURL(SURVEY_CREATE_CACHE_KEY);
    }

    // ======================================
    // SURVEY DETAIL
    // URL: /survey/detail/{id}
    // ======================================

    if (/^\/survey\/detail\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey(
            'survey_detail',
            normalized
        );
    }

    // ======================================
    // DAMAGE REPORT
    // ======================================

    if (normalized === '/pelaporan-kerusakan') {
        return getCacheURL(DAMAGE_REPORT_CACHE_KEY);
    }

    // ======================================
    // P3A INDEX
    // ======================================

    if (normalized === '/p3a') {
        return getCacheURL(P3A_INDEX_CACHE_KEY);
    }

    // ======================================
    // P3A CREATE
    // URL: /p3a/tambah
    // ======================================

    if (normalized === '/p3a/tambah') {
        return getCacheURL(P3A_CREATE_CACHE_KEY);
    }

    // ======================================
    // P3A EDIT
    // URL: /p3a/edit/{id}
    // ======================================

    if (/^\/p3a\/edit\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey(
            'p3a_edit',
            normalized
        );
    }

    // ======================================
    // PETA 360
    // ======================================

    if (normalized === '/admin_maps') {
        return getCacheURL(ADMIN_MAPS_CACHE_KEY);
    }

    if (/^\/admin_maps\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey(
            'peta360_detail',
            normalized
        );
    }

    // ======================================
    // SHP MANAGEMENT
    // ======================================

    if (normalized === '/shp') {
        return getCacheURL(SHP_CACHE_KEY);
    }

    // ======================================
    // ADD SHP
    // URL: /tambahshp
    // ======================================

    if (normalized === '/tambahshp') {
        return getCacheURL(ADD_SHP_CACHE_KEY);
    }

    // ======================================
    // ADMIN USERS
    // ======================================

    if (normalized === '/admin_users') {
        return getCacheURL(ADMIN_USERS_CACHE_KEY);
    }

    // ======================================
    // ADD USER
    // URL: /tambah_user
    // ======================================

    if (normalized === '/tambah_user') {
        return getCacheURL(ADD_USER_CACHE_KEY);
    }

    // ======================================
    // EDIT USER
    // URL: /edit_user/{id}
    // ======================================

    if (/^\/edit_user\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey(
            'admin_user_edit',
            normalized
        );
    }

    // ======================================
    // ADMIN REPORTS
    // ======================================

    if (normalized === '/admin_laporan') {
        return getCacheURL(ADMIN_REPORTS_CACHE_KEY);
    }

    // ======================================
    // DETAIL LAPORAN
    // URL: /detail_laporan/{id}
    // ======================================

    if (/^\/detail_laporan\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey(
            'report_detail',
            normalized
        );
    }

    // ======================================
    // RESPONSE REPORT
    // ======================================

    if (normalized === '/respons-pelaporan') {
        return getCacheURL(RESPONSE_REPORT_CACHE_KEY);
    }

    return null;
}

// ==========================================
// 12. HELPER: STATIC ASSET
// ==========================================

function isStaticAsset(url) {
    return STATIC_PATHS.some(path =>
        url.pathname.startsWith(path)
    );
}

// ==========================================
// 13. HELPER: EXTERNAL HOST
// ==========================================

function isExternalStatic(url) {
    return EXTERNAL_STATIC_HOSTS.includes(url.hostname);
}

// ==========================================
// 14. HELPER: ASSET DETECTION
// ==========================================

function isAssetRequest(
    request,
    url,
    isSameOrigin,
    isExternal
) {
    const isDestinationAsset =
        STATIC_DESTINATIONS.includes(request.destination);

    const isLocalAsset =
        isSameOrigin &&
        (
            isDestinationAsset ||
            isStaticAsset(url)
        );

    const isExternalAsset =
        isExternal &&
        isDestinationAsset;

    return isLocalAsset || isExternalAsset;
}

// ==========================================
// 15. PRECACHE VITE ASSETS
// OTOMATIS MEMBACA MANIFEST.JSON
// ==========================================

async function precacheViteAssets(cache) {
    try {
        console.log('[SW] Membaca Vite manifest...');

        const manifestResponse = await fetch(
            VITE_MANIFEST_URL,
            {
                cache: 'no-store'
            }
        );

        if (!manifestResponse.ok) {
            console.warn(
                '[SW] Manifest tidak ditemukan:',
                manifestResponse.status
            );

            return;
        }

        const manifest = await manifestResponse.json();

        const assetFiles = new Set();

        Object.values(manifest).forEach(entry => {
            if (!entry) return;

            // Main JS
            if (entry.file) {
                assetFiles.add(entry.file);
            }

            // CSS tambahan
            if (Array.isArray(entry.css)) {
                entry.css.forEach(file => {
                    assetFiles.add(file);
                });
            }

            // Font, image dan asset lainnya
            if (Array.isArray(entry.assets)) {
                entry.assets.forEach(file => {
                    assetFiles.add(file);
                });
            }
        });

        console.log(
            '[SW] Total asset Vite:',
            assetFiles.size
        );

        const results = await Promise.allSettled(
            Array.from(assetFiles).map(async file => {

                const assetPath = file.startsWith('/')
                    ? file
                    : `/build/${file}`;

                // Hanya cache asset dari /build/
                if (!assetPath.startsWith('/build/')) {
                    return;
                }

                const response = await fetch(
                    assetPath,
                    {
                        cache: 'reload'
                    }
                );

                if (!response.ok) {
                    throw new Error(
                        `HTTP ${response.status}: ${assetPath}`
                    );
                }

                await cache.put(
                    assetPath,
                    response
                );

                console.log(
                    '[SW] Vite asset cached:',
                    assetPath
                );
            })
        );

        const success = results.filter(
            result => result.status === 'fulfilled'
        ).length;

        const failed = results.filter(
            result => result.status === 'rejected'
        );

        console.log(
            '[SW] Vite asset berhasil:',
            success
        );

        if (failed.length > 0) {
            console.warn(
                '[SW] Vite asset gagal:',
                failed.map(item => item.reason?.message)
            );
        }

    } catch (error) {
        console.error(
            '[SW] Gagal membaca Vite manifest:',
            error
        );
    }
}

// ==========================================
// 16. PRECACHE STATIC FILES
// ==========================================

async function precacheStaticFiles(cache) {
    const urls = [
        OFFLINE_URL,
        '/icons/icon-192.png',
        '/icons/icon-512.png',
        '/manifest.webmanifest'
    ];

    await Promise.allSettled(
        urls.map(async url => {
            const response = await fetch(url, {
                cache: 'reload'
            });

            if (!response.ok) {
                throw new Error(
                    `HTTP ${response.status}: ${url}`
                );
            }

            await cache.put(url, response);

            console.log('[SW] Static cached:', url);
        })
    );
}

// ==========================================
// 17. CLEAR PRIVATE PAGE CACHE
// ==========================================

async function clearPrivatePageCache() {
    const cache = await caches.open(CACHE_NAME);

    const keys = await cache.keys();

    const fixedKeys = PRIVATE_CACHE_KEYS.map(getCacheURL);

    const dynamicKeys = keys
        .filter(request => {
            const pathname = new URL(request.url).pathname;

            return DYNAMIC_CACHE_PREFIXES.some(prefix =>
                pathname.startsWith(prefix)
            );
        })
        .map(request => request.url);

    const keysToDelete = [
        ...fixedKeys,
        ...dynamicKeys
    ];

    await Promise.all(
        keysToDelete.map(key => cache.delete(key))
    );

    console.log(
        '[SW] Private cache cleared:',
        keysToDelete.length
    );
}

// ==========================================
// 18. INSTALL
// ==========================================

self.addEventListener('install', event => {
    event.waitUntil(
        (async () => {
            console.log('[SW] Installing:', CACHE_NAME);

            const cache = await caches.open(CACHE_NAME);

            // Cache halaman offline dan icon
            await precacheStaticFiles(cache);

            // Cache CSS, JS, font dan asset Vite
            await precacheViteAssets(cache);

            console.log('[SW] Installation completed');

            await self.skipWaiting();
        })()
    );
});

// ==========================================
// 19. ACTIVATE
// ==========================================

self.addEventListener('activate', event => {
    event.waitUntil(
        (async () => {
            console.log('[SW] Activating:', CACHE_NAME);

            const keys = await caches.keys();

            // Hapus cache versi lama
            await Promise.all(
                keys
                    .filter(key =>
                        key.startsWith(CACHE_PREFIX)
                    )
                    .filter(key => key !== CACHE_NAME)
                    .map(key => caches.delete(key))
            );

            await self.clients.claim();

            console.log('[SW] Activated:', CACHE_NAME);
        })()
    );
});

// ==========================================
// 20. FETCH HANDLER
// ==========================================

self.addEventListener('fetch', event => {
    const request = event.request;
    const url = new URL(request.url);

    const isSameOrigin =
        url.origin === self.location.origin;

    const isExternal =
        isExternalStatic(url);

    // Abaikan domain eksternal yang tidak didukung
    if (!isSameOrigin && !isExternal) {
        return;
    }

    // ======================================
    // NON-GET REQUEST
    // ======================================

    if (request.method !== 'GET') {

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

                    const cache = await caches.open(CACHE_NAME);

                    if (
                        contentType.includes('text/html') &&
                        response.status >= 400
                    ) {
                        await cache.put(
                            LOGIN_CACHE_KEY,
                            response.clone()
                        );
                    }

                    if (response.ok || response.redirected) {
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
                        await clearPrivatePageCache();

                        const cache = await caches.open(CACHE_NAME);

                        await cache.delete(LOGIN_CACHE_KEY);

                        console.log('[SW] Logout successful');
                    }

                    return response;
                })()
            );
        }

        // POST, PUT, PATCH, DELETE lainnya
        // tetap diteruskan ke jaringan.
        return;
    }

    // ======================================
    // NAVIGATION REQUEST
    // ======================================

    if (
        request.mode === 'navigate' &&
        isSameOrigin
    ) {
        event.respondWith(
            (async () => {
                const pageCacheKey =
                    getPageCacheKey(url.pathname);

                try {
                    // NETWORK FIRST
                    const response = await fetch(request);

                    const contentType =
                        response.headers.get('content-type') || '';

                    const isValidHtml =
                        response.ok &&
                        !response.redirected &&
                        contentType.includes('text/html');

                    if (pageCacheKey && isValidHtml) {
                        const cache = await caches.open(CACHE_NAME);

                        await cache.put(
                            pageCacheKey,
                            response.clone()
                        );

                        console.log(
                            '[SW] Page cached:',
                            url.pathname
                        );
                    }

                    return response;

                } catch (error) {
                    console.warn(
                        '[SW] Navigation offline:',
                        url.pathname
                    );

                    // Ambil halaman terakhir dari cache
                    if (pageCacheKey) {
                        const cache = await caches.open(CACHE_NAME);

                        const cachedPage = await cache.match(
                            pageCacheKey
                        );

                        if (cachedPage) {
                            console.log(
                                '[SW] Cached page loaded:',
                                url.pathname
                            );

                            return cachedPage;
                        }
                    }

                    // Offline fallback
                    const cache = await caches.open(CACHE_NAME);

                    const offlinePage = await cache.match(
                        OFFLINE_URL
                    );

                    return offlinePage || new Response(
                        'Anda sedang offline.',
                        {
                            status: 503,
                            headers: {
                                'Content-Type': 'text/plain; charset=utf-8'
                            }
                        }
                    );
                }
            })()
        );

        return;
    }

    // ======================================
    // STATIC ASSET DETECTION
    // ======================================

    const isAsset = isAssetRequest(
        request,
        url,
        isSameOrigin,
        isExternal
    );

    if (!isAsset) {
        return;
    }

    // ======================================
    // NETWORK FIRST + CACHE FALLBACK
    // ======================================

    event.respondWith(
        (async () => {
            const cache = await caches.open(CACHE_NAME);

            try {
                // Ambil asset terbaru dari server
                const response = await fetch(request);

                // Simpan respons yang valid
                if (
                    response.ok ||
                    response.type === 'opaque'
                ) {
                    try {
                        await cache.put(
                            request,
                            response.clone()
                        );

                        console.log(
                            '[SW] Asset cached:',
                            request.destination,
                            request.url
                        );

                    } catch (cacheError) {
                        console.warn(
                            '[SW] Cache asset error:',
                            request.url,
                            cacheError
                        );
                    }

                    return response;
                }

                // Jika server mengembalikan error,
                // gunakan cache lama jika tersedia.
                const cachedResponse = await cache.match(request);

                if (cachedResponse) {
                    console.warn(
                        '[SW] Using cached asset:',
                        request.url
                    );

                    return cachedResponse;
                }

                console.error(
                    '[SW] Asset HTTP error:',
                    response.status,
                    request.url
                );

                return response;

            } catch (error) {

                // OFFLINE FALLBACK
                const cachedResponse = await cache.match(request);

                if (cachedResponse) {
                    console.log(
                        '[SW] Offline asset:',
                        request.url
                    );

                    return cachedResponse;
                }

                console.error(
                    '[SW] Asset unavailable:',
                    request.url,
                    error
                );

                return new Response(
                    'Asset tidak tersedia. Periksa koneksi internet.',
                    {
                        status: 503,
                        headers: {
                            'Content-Type': 'text/plain; charset=utf-8'
                        }
                    }
                );
            }
        })()
    );
});

// ==========================================
// 21. END SERVICE WORKER
// ==========================================
