/* =========================================================
   WEBGIS IRIGASI MALUKU UTARA
   SERVICE WORKER VERSION 13
   Laravel + Blade + JavaScript + Vite + PWA
========================================================= */

// ======================================================
// 1. CONFIGURATION
// ======================================================

const CACHE_NAME = 'webgis-irigasi-malut-v13';
const CACHE_PREFIX = 'webgis-irigasi-malut-';

const OFFLINE_URL = '/offline.html';
const VITE_MANIFEST_URL = '/build/manifest.json';

// ======================================================
// 2. PAGE CACHE KEYS
// ======================================================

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

// ======================================================
// 3. DYNAMIC CACHE PREFIXES
// ======================================================

const DYNAMIC_CACHE_PREFIXES = [
    '/__pwa_p3a_edit__/',
    '/__pwa_report_detail__/',
    '/__pwa_peta360_detail__/',
    '/__pwa_admin_user_edit__/',
    '/__pwa_survey_detail__/'
];

// ======================================================
// 4. STATIC ASSETS
// ======================================================

const STATIC_PATHS = [
    '/build/',
    '/assets/',
    '/icons/',
    '/fonts/',
    '/manifest.webmanifest',
    '/favicon.ico'
];

const EXTERNAL_STATIC_HOSTS = [
    'cdn.jsdelivr.net',
    'code.jquery.com',
    'cdn.datatables.net',
    'js.arcgis.com',
    'fonts.googleapis.com',
    'fonts.gstatic.com'
];

const STATIC_DESTINATIONS = [
    'style',
    'script',
    'font',
    'image'
];

// ======================================================
// 5. PRIVATE CACHE KEYS
// ======================================================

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

// ======================================================
// 6. HELPER FUNCTIONS
// ======================================================

function getCacheURL(path) {
    return new URL(path, self.location.origin).href;
}

function normalizePath(path) {
    let normalized = path.split('?')[0];

    if (normalized.length > 1) {
        normalized = normalized.replace(/\/+$/, '');
    }

    return normalized || '/';
}

function createDynamicCacheKey(type, path) {
    const normalized = normalizePath(path);

    return getCacheURL(
        `/__pwa_${type}__/${encodeURIComponent(normalized)}`
    );
}

// ======================================================
// 7. PAGE CACHE ROUTING
// ======================================================

function getPageCacheKey(path) {
    const normalized = normalizePath(path);

    if (normalized === '/') {
        return getCacheURL(HOME_CACHE_KEY);
    }

    if (normalized === '/login') {
        return getCacheURL(LOGIN_CACHE_KEY);
    }

    if (normalized === '/dashboard') {
        return getCacheURL(DASHBOARD_CACHE_KEY);
    }

    if (normalized === '/survey') {
        return getCacheURL(SURVEY_INDEX_CACHE_KEY);
    }

    if (normalized === '/survey/create') {
        return getCacheURL(SURVEY_CREATE_CACHE_KEY);
    }

    if (/^\/survey\/detail\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey('survey_detail', normalized);
    }

    if (normalized === '/pelaporan-kerusakan') {
        return getCacheURL(DAMAGE_REPORT_CACHE_KEY);
    }

    if (normalized === '/p3a') {
        return getCacheURL(P3A_INDEX_CACHE_KEY);
    }

    if (normalized === '/p3a/tambah') {
        return getCacheURL(P3A_CREATE_CACHE_KEY);
    }

    if (/^\/p3a\/edit\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey('p3a_edit', normalized);
    }

    if (normalized === '/admin_maps') {
        return getCacheURL(ADMIN_MAPS_CACHE_KEY);
    }

    if (/^\/admin_maps\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey('peta360_detail', normalized);
    }

    if (normalized === '/shp') {
        return getCacheURL(SHP_CACHE_KEY);
    }

    if (normalized === '/tambahshp') {
        return getCacheURL(ADD_SHP_CACHE_KEY);
    }

    if (normalized === '/admin_users') {
        return getCacheURL(ADMIN_USERS_CACHE_KEY);
    }

    if (normalized === '/tambah_user') {
        return getCacheURL(ADD_USER_CACHE_KEY);
    }

    if (/^\/edit_user\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey('admin_user_edit', normalized);
    }

    if (normalized === '/admin_laporan') {
        return getCacheURL(ADMIN_REPORTS_CACHE_KEY);
    }

    if (/^\/detail_laporan\/[^/]+$/.test(normalized)) {
        return createDynamicCacheKey('report_detail', normalized);
    }

    if (normalized === '/respons-pelaporan') {
        return getCacheURL(RESPONSE_REPORT_CACHE_KEY);
    }

    return null;
}

function isStaticAsset(url) {
    return STATIC_PATHS.some(path =>
        url.pathname.startsWith(path)
    );
}

function isExternalStatic(url) {
    return EXTERNAL_STATIC_HOSTS.includes(url.hostname);
}

function isAssetRequest(request, url, isSameOrigin, isExternal) {
    const isDestinationAsset =
        STATIC_DESTINATIONS.includes(request.destination);

    const isLocalAsset =
        isSameOrigin &&
        (isDestinationAsset || isStaticAsset(url));

    const isExternalAsset =
        isExternal && isDestinationAsset;

    return isLocalAsset || isExternalAsset;
}

// ======================================================
// 8. PRECACHE VITE ASSETS
// ======================================================

async function precacheViteAssets(cache) {
    try {
        console.log('[SW] Membaca Vite manifest...');

        const manifestResponse = await fetch(
            VITE_MANIFEST_URL,
            { cache: 'no-store' }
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

            if (entry.file) {
                assetFiles.add(entry.file);
            }

            if (Array.isArray(entry.css)) {
                entry.css.forEach(file => assetFiles.add(file));
            }

            if (Array.isArray(entry.assets)) {
                entry.assets.forEach(file => assetFiles.add(file));
            }
        });

        console.log('[SW] Total asset Vite:', assetFiles.size);

        const results = await Promise.allSettled(
            Array.from(assetFiles).map(async file => {
                const assetPath = file.startsWith('/')
                    ? file
                    : `/build/${file}`;

                if (!assetPath.startsWith('/build/')) {
                    return;
                }

                const response = await fetch(assetPath, {
                    cache: 'reload'
                });

                if (!response.ok) {
                    throw new Error(
                        `HTTP ${response.status}: ${assetPath}`
                    );
                }

                await cache.put(assetPath, response);

                console.log('[SW] Vite asset cached:', assetPath);
            })
        );

        const success = results.filter(
            result => result.status === 'fulfilled'
        ).length;

        const failed = results.filter(
            result => result.status === 'rejected'
        );

        console.log('[SW] Vite asset berhasil:', success);

        if (failed.length > 0) {
            console.warn(
                '[SW] Vite asset gagal:',
                failed.map(item => item.reason?.message)
            );
        }

    } catch (error) {
        console.error('[SW] Gagal membaca Vite manifest:', error);
    }
}

// ======================================================
// 9. PRECACHE STATIC FILES
// ======================================================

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
                throw new Error(`HTTP ${response.status}: ${url}`);
            }

            await cache.put(url, response);

            console.log('[SW] Static cached:', url);
        })
    );
}

// ======================================================
// 10. CLEAR PRIVATE PAGE CACHE
// ======================================================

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

// ======================================================
// 11. INSTALL
// ======================================================

self.addEventListener('install', event => {
    event.waitUntil(
        (async () => {
            console.log('[SW] Installing:', CACHE_NAME);

            const cache = await caches.open(CACHE_NAME);

            await precacheStaticFiles(cache);
            await precacheViteAssets(cache);

            console.log('[SW] Installation completed');

            await self.skipWaiting();
        })()
    );
});

// ======================================================
// 12. ACTIVATE
// ======================================================

self.addEventListener('activate', event => {
    event.waitUntil(
        (async () => {
            console.log('[SW] Activating:', CACHE_NAME);

            const keys = await caches.keys();

            await Promise.all(
                keys
                    .filter(key => key.startsWith(CACHE_PREFIX))
                    .filter(key => key !== CACHE_NAME)
                    .map(key => caches.delete(key))
            );

            await self.clients.claim();

            console.log('[SW] Activated:', CACHE_NAME);
        })()
    );
});

// ======================================================
// 13. FETCH HANDLER
// ======================================================

self.addEventListener('fetch', event => {
    const request = event.request;
    const url = new URL(request.url);

    const isSameOrigin =
        url.origin === self.location.origin;

    const isExternal =
        isExternalStatic(url);

    // ==============================================
    // VITE BUILD ASSETS - CACHE FIRST
    // ==============================================

    if (
        request.method === 'GET' &&
        isSameOrigin &&
        url.pathname.startsWith('/build/')
    ) {
        event.respondWith(
            (async () => {
                const cache = await caches.open(CACHE_NAME);

                const cachedResponse = await cache.match(
                    request,
                    { ignoreSearch: true }
                );

                if (cachedResponse) {
                    return cachedResponse;
                }

                try {
                    const response = await fetch(request);

                    if (response.ok) {
                        await cache.put(
                            request,
                            response.clone()
                        );
                    }

                    return response;

                } catch (error) {
                    console.error(
                        '[SW] Vite asset tidak tersedia:',
                        request.url,
                        error
                    );

                    return new Response(
                        'Asset tidak tersedia secara offline.',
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

    // ==============================================
    // IGNORE UNSUPPORTED EXTERNAL HOSTS
    // ==============================================

    if (!isSameOrigin && !isExternal) {
        return;
    }

    // ==============================================
    // NON-GET REQUEST
    // ==============================================

    if (request.method !== 'GET') {
        if (!isSameOrigin) {
            return;
        }

        // LOGIN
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

        // LOGOUT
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

        // POST, PUT, PATCH, DELETE lainnya diteruskan ke jaringan.
        return;
    }

    // ==============================================
    // NAVIGATION REQUEST
    // ==============================================

    if (
        request.mode === 'navigate' &&
        isSameOrigin
    ) {
        event.respondWith(
            (async () => {
                const pageCacheKey =
                    getPageCacheKey(url.pathname);

                try {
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

    // ==============================================
    // STATIC ASSET DETECTION
    // ==============================================

    const isAsset = isAssetRequest(
        request,
        url,
        isSameOrigin,
        isExternal
    );

    if (!isAsset) {
        return;
    }

    // ==============================================
    // NETWORK FIRST + CACHE FALLBACK
    // UNTUK ASSET NON-VITE / EKSTERNAL
    // ==============================================

    event.respondWith(
        (async () => {
            const cache = await caches.open(CACHE_NAME);

            try {
                const response = await fetch(request);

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

// ======================================================
// 14. END SERVICE WORKER
// ======================================================