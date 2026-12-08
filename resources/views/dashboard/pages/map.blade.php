@extends('dashboard.layouts.index')


@section('konten')
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: Arial, sans-serif;
        }

        .header {
            height: 60px;
            background: #1f2937;
            color: white;
            display: flex;
            align-items: center;
            padding: 0 20px;
        }

        #viewDiv {
            width: 100%;
            height: 100vh;
        }

        #layer-panel {
            position: absolute;
            top: 75px;
            right: 20px;
            z-index: 100;
            width: 260px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .layer-header {
            padding: 15px;
            border-bottom: 1px solid #ddd;
            font-size: 15px;
            font-weight: bold;
        }

        .layer-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }

        .layer-item:hover {
            background: #f5f5f5;
        }

        .layer-eye {
            width: 30px;
            border: none;
            background: transparent;
            cursor: pointer;
            font-size: 18px;
        }

        .layer-name {
            flex: 1;
            font-size: 13px;
        }

        /* =========================================
                                                                                                                                                                                                                                                                                                                                                                                                                                       ARCGIS POPUP - MAIN CONTAINER
                                                                                                                                                                                                                                                                                                                                                                                                                                    ========================================= */

        .esri-popup__main-container {
            min-width: 300px !important;
            max-width: 400px !important;
            max-height: 400px !important;
            background: #ffffff !important;
        }

        /* =========================================
                                                                                                                                                                                                                                                                                                                                                                                                                                       POPUP CONTENT VISIBILITY
                                                                                                                                                                                                                                                                                                                                                                                                                                    ========================================= */

        .esri-popup .esri-features__content-feature,
        .esri-popup .esri-features__heading,
        .esri-popup .esri-feature-content,
        .esri-popup .esri-feature__content-node,
        .esri-popup .esri-features__container {
            visibility: visible !important;
            opacity: 1 !important;
        }

        /* =========================================
                                                                                                                                                                                                                                                                                                                                                                                                                                       POPUP TEXT
                                                                                                                                                                                                                                                                                                                                                                                                                                    ========================================= */

        .esri-popup .esri-features__heading {
            color: #323232 !important;
            font-size: 16px !important;
            font-weight: 700 !important;
        }

        .esri-popup .esri-feature-content,
        .esri-popup .esri-feature-content * {
            color: #323232 !important;
            font-size: 14px !important;
            line-height: 1.6 !important;
        }

        /* =========================================
                                                                                                                                                                                                                                                                                                                                                                                                                                       POPUP BACKGROUND
                                                                                                                                                                                                                                                                                                                                                                                                                                    ========================================= */

        .esri-popup .esri-features__content-feature,
        .esri-popup .esri-features__container {
            background: #ffffff !important;
        }


        .survey-popup {
            padding: 12px;
            color: #323232;
            font-size: 13px;
        }

        .survey-popup-section {
            margin-bottom: 18px;
        }

        .survey-popup-section h4 {
            font-size: 14px;
            font-weight: 700;
            color: #1769aa !important;
            border-bottom: 1px solid #eeeeee;
            padding-bottom: 8px;
            margin-bottom: 10px;
        }

        .survey-popup-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 7px 0;
            border-bottom: 1px solid #f1f1f1;
        }

        .survey-popup-row span {
            color: #777777 !important;
            flex: 0 0 42%;
        }

        .survey-popup-row strong {
            color: #323232 !important;
            font-weight: 600;
            text-align: right;
            overflow-wrap: anywhere;
        }


        /* GALERI FOTO SURVEY123 */

        .survey-photo-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            margin-top: 12px;
        }

        .survey-photo-item {
            min-width: 0;
            overflow: hidden;
            border: 1px solid #eeeeee;
            border-radius: 8px;
            background: #ffffff;
        }

        .survey-photo-item img {
            display: block;
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 7px;
            cursor: pointer;
        }

        .survey-photo-name {
            padding: 7px;
            font-size: 11px;
            color: #555555 !important;
            overflow-wrap: anywhere;
        }

        .survey-no-photo {
            padding: 15px;
            text-align: center;
            color: #777777 !important;
            background: #f5f5f5;
            border-radius: 8px;
        }
    </style>
    <main class="main users chart-page" id="skip-target">
        <div class="container">
            <div class="row">
                <h1>Peta Irigasi</h1>
            </div>

            <div id="layer-panel">
                <div class="layer-header">
                    <strong>Daftar Layer</strong>
                </div>

                <div id="layer-list"></div>
            </div>
            <div id="viewDiv" style="height: 100vh; width: 100%;"></div>

        </div>
    </main>


    <script type="module">
        // ==========================================
        // 1. IMPORT ARCGIS SDK
        // ==========================================

        import Map from "https://js.arcgis.com/4.31/@arcgis/core/Map.js";
        import MapView from "https://js.arcgis.com/4.31/@arcgis/core/views/MapView.js";
        import GraphicsLayer from "https://js.arcgis.com/4.31/@arcgis/core/layers/GraphicsLayer.js";
        import Graphic from "https://js.arcgis.com/4.31/@arcgis/core/Graphic.js";
        import Polygon from "https://js.arcgis.com/4.31/@arcgis/core/geometry/Polygon.js";
        import Point from "https://js.arcgis.com/4.31/@arcgis/core/geometry/Point.js";
        import Polyline from "https://js.arcgis.com/4.31/@arcgis/core/geometry/Polyline.js";


        // ==========================================
        // 2. KONFIGURASI PETA
        // ==========================================

        const map = new Map({
            basemap: "gray-vector"

        });

        const view = new MapView({
            container: "viewDiv",
            map: map,
            center: [109.35, -0.08],
            zoom: 11,
            popupEnabled: true
        });

        view.popupEnabled = true;


        // ==========================================
        // 3. MEMBUAT LAYER
        // ==========================================

        // Layer Shape / Polygon
        const shapeLayer = new GraphicsLayer({
            title: "Shape / Polygon",
            visible: false
        });

        // Layer Survey123
        const surveyLayer = new GraphicsLayer({
            title: "Survey123 - Titik Survey",
            visible: false
        });

        // Layer Jaringan Irigasi
        const irigasiLayer = new GraphicsLayer({
            title: "Jaringan Irigasi",
            visible: false
        });


        // Masukkan semua layer ke peta
        map.addMany([
            shapeLayer,
            surveyLayer,


        ]);


        // ==========================================
        // 4. HELPER
        // ==========================================

        function escapeHTML(value) {
            return String(value ?? "-").replace(/[&<>"']/g, char => ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            })[char]);
        }

        function formatTanggal(timestamp) {
            if (!timestamp) return "-";

            const date = new Date(timestamp);

            if (isNaN(date.getTime())) return "-";

            return date.toLocaleDateString("id-ID", {
                day: "2-digit",
                month: "long",
                year: "numeric"
            });
        }

        function formatWaktu(timestamp) {
            if (!timestamp) return "-";

            const date = new Date(timestamp);

            if (isNaN(date.getTime())) return "-";

            return date.toLocaleString("id-ID", {
                day: "2-digit",
                month: "long",
                year: "numeric",
                hour: "2-digit",
                minute: "2-digit"
            });
        }


        // ==========================================
        // 5. LOAD SHAPE DARI LARAVEL
        // ==========================================

        // async function loadShape() {
        //     console.log("Memuat Shape / Polygon...");

        //     const response = await fetch("/arcgis/features");

        //     if (!response.ok) {
        //         throw new Error("Gagal mengambil data Shape.");
        //     }

        //     const data = await response.json();

        //     if (data.error || data.status === false) {
        //         throw new Error(data.message || "Gagal mengambil data Shape.");
        //     }

        //     if (!data.features || data.features.length === 0) {
        //         console.warn("Data Shape tidak ditemukan.");
        //         shapeLayer.removeAll();
        //         return;
        //     }

        //     shapeLayer.removeAll();

        //     data.features.forEach(feature => {
        //         const geometry = feature.geometry;
        //         const rings = geometry?.rings ?? [];

        //         if (!rings.length) return;

        //         const polygon = new Polygon({
        //             rings: rings,
        //             spatialReference: geometry.spatialReference ||
        //                 data.spatialReference || {
        //                     wkid: 4326
        //                 }
        //         });

        //         const graphic = new Graphic({
        //             geometry: polygon,
        //             attributes: feature.attributes,

        //             symbol: {
        //                 type: "simple-fill",
        //                 color: [0, 150, 100, 0.25],
        //                 outline: {
        //                     color: [0, 100, 70, 1],
        //                     width: 1.5
        //                 }
        //             },

        //             popupTemplate: {
        //                 title: "Informasi Shape",
        //                 content: `
    //                 <b>Luas:</b>
    //                 ${escapeHTML(feature.attributes?.luas)}
    //             `
        //             }
        //         });

        //         shapeLayer.add(graphic);
        //     });

        //     console.log(
        //         "Shape berhasil dimuat:",
        //         shapeLayer.graphics.length
        //     );

        // }
        async function loadShape() {
            try {
                console.log('Memuat Shape / Polygon...');

                const response = await fetch('/arcgis/features-irigasi');
                const data = await response.json();

                console.log('Shape geometry type:', data.geometryType);
                console.log('Jumlah Shape:', data.features?.length);

                shapeLayer.removeAll();

                let berhasil = 0;

                for (const feature of data.features ?? []) {
                    const geometry = feature.geometry;

                    if (!geometry?.rings?.length) {
                        console.warn('Geometry tidak memiliki rings:', feature);
                        continue;
                    }

                    const polygon = new Polygon({
                        rings: geometry.rings,
                        spatialReference: {
                            wkid: geometry.spatialReference?.wkid || 4326
                        }
                    });

                    const graphic = new Graphic({
                        geometry: polygon,
                        attributes: feature.attributes,

                        symbol: {
                            type: 'simple-fill',
                            color: [255, 87, 34, 0.25],
                            outline: {
                                color: '#ff5722',
                                width: 2
                            }
                        },

                        popupTemplate: {
                            title: 'Informasi Shape',
                            content: Object.entries(feature.attributes ?? {})
                                .map(([key, value]) =>
                                    `<b>${key}</b>: ${value ?? '-'}`
                                )
                                .join('<br>')
                        }
                    });

                    shapeLayer.add(graphic);
                    berhasil++;
                }

                console.log('Shape berhasil dimuat:', berhasil);

            } catch (error) {
                console.error('Gagal memuat Shape:', error);
            }
        }
        async function loadPotensialAha() {
            try {
                console.log('Memuat Shape / Polygon...');

                const response = await fetch('/arcgis/features-aha-potensial');
                const data = await response.json();

                console.log('Shape geometry type:', data.geometryType);
                console.log('Jumlah Shape:', data.features?.length);


                let berhasil = 0;

                for (const feature of data.features ?? []) {
                    const geometry = feature.geometry;

                    if (!geometry?.rings?.length) {
                        console.warn('Geometry tidak memiliki rings:', feature);
                        continue;
                    }

                    const polygon = new Polygon({
                        rings: geometry.rings,
                        spatialReference: {
                            wkid: geometry.spatialReference?.wkid || 4326
                        }
                    });

                    const graphic = new Graphic({
                        geometry: polygon,
                        attributes: feature.attributes,

                        symbol: {
                            type: 'simple-fill',
                            color: [37, 150, 190, 0.2],
                            outline: {
                                color: '#2596be',
                                width: 2
                            }
                        },

                        popupTemplate: {
                            title: 'Informasi Shape',
                            content: Object.entries(feature.attributes ?? {})
                                .map(([key, value]) =>
                                    `<b>${key}</b>: ${value ?? '-'}`
                                )
                                .join('<br>')
                        }
                    });


                    berhasil++;
                }

                console.log('Shape berhasil dimuat:', berhasil);

            } catch (error) {
                console.error('Gagal memuat Shape:', error);
            }
        }
        // ==========================================
        // 6. LOAD SURVEY123 DARI LARAVEL
        // ==========================================

        async function loadSurvey() {
            console.log("Memuat data Survey123...");

            const response = await fetch(
                "/arcgis/features/survey-points"
            );

            if (!response.ok) {
                throw new Error("Gagal mengambil data Survey123.");
            }

            const data = await response.json();

            if (data.error || data.status === false) {
                throw new Error(
                    data.message || "Gagal mengambil data Survey123."
                );
            }

            if (!data.features || data.features.length === 0) {
                console.warn("Data Survey123 tidak ditemukan.");
                surveyLayer.removeAll();
                return;
            }

            surveyLayer.removeAll();

            data.features.forEach(feature => {
                const geometry = feature.geometry;
                const attr = feature.attributes || {};

                if (
                    !geometry ||
                    !Number.isFinite(geometry.x) ||
                    !Number.isFinite(geometry.y)
                ) {
                    return;
                }

                // Validasi koordinat geografis
                if (
                    geometry.x === 0 ||
                    geometry.y === 0 ||
                    geometry.x < -180 ||
                    geometry.x > 180 ||
                    geometry.y < -90 ||
                    geometry.y > 90
                ) {
                    return;
                }

                const point = new Point({
                    longitude: geometry.x,
                    latitude: geometry.y,
                    spatialReference: {
                        wkid: 4326
                    }
                });

                const graphic = new Graphic({
                    geometry: point,
                    attributes: attr,

                    symbol: {
                        type: "simple-marker",
                        color: "#00bcd4",
                        size: 12,
                        outline: {
                            color: "#ffffff",
                            width: 2
                        }
                    },

                    popupTemplate: {
                        title: "Detail Survei Bangunan",
                        content: "Memuat informasi survei..."
                    }
                });

                surveyLayer.add(graphic);
            });

            console.log(
                "Survey123 berhasil dimuat:",
                surveyLayer.graphics.length
            );
        }


        // ==========================================
        // 7. LOAD JARINGAN IRIGASI DARI LARAVEL
        // ==========================================

        async function loadIrigasi() {
            console.log("Memuat Polygon Jaringan Irigasi...");

            const url = window.arcgisLayerConfig?.irigasi;

            if (!url) {
                throw new Error(
                    "URL endpoint Jaringan Irigasi tidak ditemukan."
                );
            }

            const response = await fetch(url);

            if (!response.ok) {
                throw new Error(
                    `Gagal mengambil data Irigasi. HTTP ${response.status}`
                );
            }

            const data = await response.json();

            if (data.error || data.status === false) {
                throw new Error(
                    data.message ||
                    data.error?.message ||
                    "Gagal mengambil data Jaringan Irigasi."
                );
            }

            if (!data.features || data.features.length === 0) {
                console.warn("Data Jaringan Irigasi tidak ditemukan.");

                return;
            }


            data.features.forEach(feature => {
                const geometry = feature.geometry;
                const rings = geometry?.rings;

                if (!rings || !rings.length) return;

                const polygon = new Polygon({
                    rings: rings,

                    spatialReference: geometry.spatialReference ||
                        data.spatialReference || {
                            wkid: 4326
                        }
                });

                const attr = feature.attributes || {};

                const graphic = new Graphic({
                    geometry: polygon,
                    attributes: attr,

                    symbol: {
                        type: "simple-fill",
                        color: [255, 255, 0, 0.35],
                        outline: {
                            color: [180, 140, 0, 1],
                            width: 1.5
                        }
                    },

                    popupTemplate: {
                        title: "{NAMOBJ}",
                        content: `
                        <div>
                            <b>Nama Daerah Irigasi:</b>
                            {NAMA_DI}
                        </div>

                        <div>
                            <b>Luas:</b>
                            {LUAS_HA} Ha
                        </div>

                        <div>
                            <b>Keterangan:</b>
                            {KET}
                        </div>
                    `
                    }
                });



            });





            // Arahkan peta ke lokasi polygon Irigasi

        }
        // async function loadDynamicLayers() {
        //     console.log("Memuat layer dinamis...");

        //     const response = await fetch('/arcgis/features-irigasi');

        //     if (!response.ok) {
        //         throw new Error(`Gagal mengambil layer dinamis. HTTP ${response.status}`);
        //     }

        //     const data = await response.json();

        //     if (data.status === false) {
        //         throw new Error(data.message || "Gagal mengambil layer dinamis.");
        //     }

        //     const features = data.features ?? [];

        //     // Kelompokkan fitur berdasarkan GIS Layer ID
        //     const groupedLayers = new globalThis.Map();

        //     features.forEach(feature => {
        //         const attr = feature.attributes ?? {};
        //         const layerId = attr.gis_layer_id;

        //         if (layerId == null) return;

        //         if (!groupedLayers.has(layerId)) {
        //             groupedLayers.set(layerId, {
        //                 id: layerId,
        //                 name: attr.gis_layer_name || `Layer ${layerId}`,
        //                 features: []
        //             });
        //         }

        //         groupedLayers.get(layerId).features.push(feature);
        //     });

        //     // Buat GraphicsLayer untuk masing-masing layer database
        //     for (const item of groupedLayers.values()) {

        //         const graphicsLayer = new GraphicsLayer({
        //             title: item.name,
        //             visible: false
        //         });

        //         item.features.forEach(feature => {
        //             const geometry = feature.geometry;
        //             const attributes = feature.attributes ?? {};

        //             if (!geometry) return;

        //             let arcgisGeometry;
        //             let symbol;

        //             // POLYGON
        //             if (geometry.rings?.length) {
        //                 arcgisGeometry = new Polygon({
        //                     rings: geometry.rings,
        //                     spatialReference: geometry.spatialReference || {
        //                         wkid: 4326
        //                     }
        //                 });

        //                 symbol = {
        //                     type: "simple-fill",
        //                     color: [0, 150, 100, 0.25],
        //                     outline: {
        //                         color: [0, 100, 70, 1],
        //                         width: 1.5
        //                     }
        //                 };
        //             }

        //             // POLYLINE
        //             else if (geometry.paths?.length) {
        //                 arcgisGeometry = new Polyline({
        //                     paths: geometry.paths,
        //                     spatialReference: geometry.spatialReference || {
        //                         wkid: 4326
        //                     }
        //                 });

        //                 symbol = {
        //                     type: "simple-line",
        //                     color: [255, 140, 0, 1],
        //                     width: 2
        //                 };
        //             }

        //             // Geometry tidak dikenal
        //             else {
        //                 console.warn("Geometry tidak dikenali:", feature);
        //                 return;
        //             }

        //             const graphic = new Graphic({
        //                 geometry: arcgisGeometry,
        //                 attributes: attributes,
        //                 symbol: symbol,

        //                 popupTemplate: {
        //                     title: item.name,
        //                     content: Object.entries(attributes)
        //                         .map(([key, value]) =>
        //                             `<b>${escapeHTML(key)}</b>: ${escapeHTML(value)}`
        //                         )
        //                         .join("<br>")
        //                 }
        //             });

        //             graphicsLayer.add(graphic);
        //         });

        //         // Masukkan layer ke peta
        //         map.add(graphicsLayer);

        //         // Masukkan ke daftar kontrol layer
        //         layerObjects.push({
        //             id: `dynamic-${item.id}`,
        //             name: item.name,
        //             layer: graphicsLayer,
        //             loaded: true,
        //             load: async () => {}
        //         });
        //     }

        //     console.log(
        //         "Layer dinamis berhasil dimuat:",
        //         groupedLayers.size
        //     );
        // }

        async function loadDynamicLayers() {
            console.log("Memuat layer dinamis...");

            const response = await fetch('/arcgis/features-irigasi');

            if (!response.ok) {
                throw new Error(`Gagal mengambil layer dinamis. HTTP ${response.status}`);
            }

            const data = await response.json();

            if (data.status === false) {
                throw new Error(data.message || "Gagal mengambil layer dinamis.");
            }

            const features = data.features ?? [];

            // Kelompokkan fitur berdasarkan GIS Layer ID
            const groupedLayers = new globalThis.Map();

            features.forEach(feature => {
                const attr = feature.attributes ?? {};
                const layerId = attr.gis_layer_id;

                if (layerId == null) return;

                if (!groupedLayers.has(layerId)) {
                    groupedLayers.set(layerId, {
                        id: layerId,
                        name: attr.gis_layer_name || `Layer ${layerId}`,
                        color: normalizeLayerColor(attr.gis_layer_color),
                        features: []
                    });
                }

                groupedLayers.get(layerId).features.push(feature);
            });

            // Buat GraphicsLayer untuk masing-masing layer database
            for (const item of groupedLayers.values()) {

                const graphicsLayer = new GraphicsLayer({
                    title: item.name,
                    visible: false
                });

                item.features.forEach(feature => {
                    const geometry = feature.geometry;
                    const attributes = feature.attributes ?? {};

                    if (!geometry) return;

                    let arcgisGeometry;
                    let symbol;

                    // POLYGON
                    if (geometry.rings?.length) {
                        arcgisGeometry = new Polygon({
                            rings: geometry.rings,
                            spatialReference: geometry.spatialReference || {
                                wkid: 4326
                            }
                        });

                        symbol = {
                            type: "simple-fill",
                            color: item.color,
                            outline: {
                                color: [
                                    item.color[0],
                                    item.color[1],
                                    item.color[2],
                                    1
                                ],
                                width: 1.5
                            }
                        };
                    }

                    // POLYLINE
                    else if (geometry.paths?.length) {
                        arcgisGeometry = new Polyline({
                            paths: geometry.paths,
                            spatialReference: geometry.spatialReference || {
                                wkid: 4326
                            }
                        });

                        symbol = {
                            type: "simple-line",
                            color: item.color,
                            width: 2
                        };
                    }

                    // Geometry tidak dikenal
                    else {
                        console.warn("Geometry tidak dikenali:", feature);
                        return;
                    }

                    const graphic = new Graphic({
                        geometry: arcgisGeometry,
                        attributes: attributes,
                        symbol: symbol,

                        popupTemplate: {
                            title: item.name,
                            content: Object.entries(attributes)
                                .map(([key, value]) =>
                                    `<b>${escapeHTML(key)}</b>: ${escapeHTML(value)}`
                                )
                                .join("<br>")
                        }
                    });

                    graphicsLayer.add(graphic);
                });

                // Masukkan layer ke peta
                map.add(graphicsLayer);

                // Masukkan ke daftar kontrol layer
                layerObjects.push({
                    id: `dynamic-${item.id}`,
                    name: item.name,
                    layer: graphicsLayer,
                    loaded: true,
                    load: async () => {}
                });
            }

            console.log(
                "Layer dinamis berhasil dimuat:",
                groupedLayers.size
            );
        }

        // Normalisasi warna RGBA
        function normalizeLayerColor(color) {
            const defaultColor = [255, 152, 0, 0.5];

            if (!Array.isArray(color) || color.length < 4) {
                return defaultColor;
            }

            const rgba = color.map(Number);

            if (
                rgba.slice(0, 3).some(value =>
                    !Number.isFinite(value) || value < 0 || value > 255
                ) ||
                !Number.isFinite(rgba[3]) ||
                rgba[3] < 0 ||
                rgba[3] > 1
            ) {
                return defaultColor;
            }

            return rgba;
        }
        // ==========================================
        // 8. FOTO DOKUMENTASI SURVEY123
        // ==========================================

        async function getSurveyPhotos(objectId) {
            try {
                const url = `/arcgis/features/survey-points/${encodeURIComponent(objectId)}/attachments`;

                console.log("Object ID:", objectId);
                console.log("Request URL:", url);

                const response = await fetch(url);

                console.log("HTTP Status:", response.status);

                const responseText = await response.text();

                console.log("Response:", responseText);

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${responseText}`);
                }

                const result = JSON.parse(responseText);

                if (!result.status || !result.attachments?.length) {
                    return `
                <div class="survey-no-photo">
                    Belum ada foto dokumentasi.
                </div>
            `;
                }

                return `
            <div class="survey-photo-grid">
                ${result.attachments.map(photo => {
                    const url = escapeHTML(photo.url);
                    const name = escapeHTML(photo.name);

                    return `
                            <div class="survey-photo-item">
                                <a href="${url}" target="_blank" rel="noopener">
                                    <img src="${url}" alt="${name}" loading="lazy">
                                </a>
                                <div class="survey-photo-name">${name}</div>
                            </div>
                        `;
                }).join("")}
            </div>
        `;

            } catch (error) {
                console.error("SURVEY PHOTO ERROR:", error);

                return `
            <div class="survey-no-photo">
                Foto dokumentasi gagal dimuat.
                <br>
                <small>${escapeHTML(error.message)}</small>
            </div>
        `;
            }
        }

        // ==========================================
        // 9. POPUP SURVEY123
        // ==========================================

        view.on("click", async function(event) {
            const hit = await view.hitTest(event);

            const graphicResult = hit.results.find(result =>
                result.graphic &&
                result.graphic.layer === surveyLayer
            );

            if (!graphicResult) {
                return;
            }

            const graphic = graphicResult.graphic;
            const attr = graphic.attributes;

            const objectId =
                attr.objectid ??
                attr.OBJECTID ??
                attr.ObjectID;

            if (objectId == null) {
                console.warn("ObjectID Survey123 tidak ditemukan.");
                return;
            }

            view.popup.open({
                title: "Detail Survei Bangunan",
                content: "Memuat informasi dan foto...",
                location: graphic.geometry
            });

            const photoHTML = await getSurveyPhotos(objectId);

            const popupHTML = `
            <div class="survey-popup">

                <div class="survey-popup-section">
                    <h4>Informasi Bangunan</h4>

                    <div class="survey-popup-row">
                        <span>ID Survey</span>
                        <strong>${escapeHTML(objectId)}</strong>
                    </div>

                    <div class="survey-popup-row">
                        <span>Jenis Bangunan</span>
                        <strong>${escapeHTML(attr.jenis_bangunan)}</strong>
                    </div>

                    <div class="survey-popup-row">
                        <span>Tipe Bangunan</span>
                        <strong>${escapeHTML(attr.tipe_bangunan)}</strong>
                    </div>

                    <div class="survey-popup-row">
                        <span>Fungsi Bangunan</span>
                        <strong>${escapeHTML(attr.fungsi_bangunan)}</strong>
                    </div>

                    <div class="survey-popup-row">
                        <span>Kondisi Bangunan</span>
                        <strong>${escapeHTML(attr.kondisi_bangunan)}</strong>
                    </div>

                    <div class="survey-popup-row">
                        <span>Tanggal Survei</span>
                        <strong>${formatTanggal(attr.tanggal_survei)}</strong>
                    </div>
                </div>

                <div class="survey-popup-section">
                    <h4>Informasi Administrasi</h4>

                    <div class="survey-popup-row">
                        <span>Global ID</span>
                        <strong>${escapeHTML(attr.globalid)}</strong>
                    </div>

                    <div class="survey-popup-row">
                        <span>Dibuat Oleh</span>
                        <strong>${escapeHTML(attr.Creator)}</strong>
                    </div>

                    <div class="survey-popup-row">
                        <span>Waktu Pembuatan</span>
                        <strong>${formatWaktu(attr.CreationDate)}</strong>
                    </div>

                    <div class="survey-popup-row">
                        <span>Diedit Oleh</span>
                        <strong>${escapeHTML(attr.Editor)}</strong>
                    </div>

                    <div class="survey-popup-row">
                        <span>Waktu Perubahan</span>
                        <strong>${formatWaktu(attr.EditDate)}</strong>
                    </div>
                </div>

                <div class="survey-popup-section">
                    <h4>Dokumentasi Foto</h4>
                    ${photoHTML}
                </div>

            </div>
        `;

            if (view.popup.visible) {
                view.popup.title = "Detail Survei Bangunan";
                view.popup.content = popupHTML;
            }
        });


        // ==========================================
        // 10. LAYER CONTROL INDIVIDUAL
        // ==========================================

        const layerObjects = [{
                id: "shape",
                name: "Shape / Polygon",
                layer: shapeLayer,
                loaded: false,
                load: loadShape
            },
            {
                id: "survey",
                name: "Survey123 - Titik Survey",
                layer: surveyLayer,
                loaded: false,
                load: loadSurvey
            },

        ];

        //load data shp dinamis

        // ==========================================
        // 10A. LOAD LAYER DINAMIS DARI DATABASE
        // ==========================================



        // ==========================================
        // 11. RENDER LAYER PANEL
        // ==========================================

        function renderLayerPanel() {
            const layerList = document.getElementById("layer-list");

            if (!layerList) {
                console.warn("Elemen #layer-list tidak ditemukan.");
                return;
            }

            layerList.innerHTML = "";

            layerObjects.forEach(item => {
                const row = document.createElement("div");
                row.className = "layer-item";

                const checkbox = document.createElement("input");
                checkbox.type = "checkbox";
                checkbox.checked = item.layer.visible;

                const label = document.createElement("span");
                label.className = "layer-name";
                label.textContent = item.name;

                checkbox.addEventListener("change", async function() {
                    const isVisible = checkbox.checked;

                    if (!isVisible) {
                        item.layer.visible = false;
                        return;
                    }

                    checkbox.disabled = true;

                    try {
                        if (!item.loaded) {
                            await item.load();
                            item.loaded = true;
                        }

                        item.layer.visible = true;

                    } catch (error) {
                        console.error(
                            "Gagal memuat layer " + item.name,
                            error
                        );

                        checkbox.checked = false;
                        item.layer.visible = false;

                    } finally {
                        checkbox.disabled = false;
                    }
                });

                row.appendChild(checkbox);
                row.appendChild(label);

                layerList.appendChild(row);
            });
        }


        // ==========================================
        // 12. INISIALISASI
        // ==========================================
        await view.when();

        // Ambil seluruh layer dinamis dari Laravel
        try {
            await loadDynamicLayers();
        } catch (error) {
            console.error("Gagal memuat layer dinamis:", error);
        }

        // Render layer statis dan dinamis
        renderLayerPanel();

        console.log("WebGIS berhasil diinisialisasi.");
        console.log("Basemap:", map.basemap.id);
    </script>
@endsection
