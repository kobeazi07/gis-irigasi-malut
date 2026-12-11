{{-- @extends('dashboard.layouts.index') --}}
@extends('frontend.layouts.index')
{{-- 
@section('konten') --}}
@section('standalone')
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

        /* #layer-panel {
                                                                                                                                                                            position: absolute;
                                                                                                                                                                            top: 75px;
                                                                                                                                                                            right: 20px;
                                                                                                                                                                            z-index: 100;
                                                                                                                                                                            width: 100px;
                                                                                                                                                                            background: #fff;
                                                                                                                                                                            border-radius: 8px;
                                                                                                                                                                            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.2);
                                                                                                                                                                            overflow: hidden;
                                                                                                                                                                        } */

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
            font-size: 11px;
            font-weight: bold;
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

        #viewDiv .esri-zoom {
            display: flex !important;
            flex-direction: column;
            background: #ffffff !important;
            z-index: 10;
        }

        #skip-target,
        #skip-target>.container {
            width: 100%;
            max-width: 100%;
            margin-left: 0;
            margin-right: 0;
            padding-left: 0;
            padding-right: 0;
        }

        #viewDiv .esri-zoom .esri-widget--button {
            width: 48px !important;
            height: 48px !important;
            background-color: #ffffff !important;
            color: #333333 !important;
            border: 1px solid #ddd !important;
            display: flex !important;
            align-items: center;
            justify-content: center;
        }

        #viewDiv .esri-zoom .esri-icon {
            color: #333333 !important;
            font-size: 18px !important;
        }

        /* Tombol Toggle Layer */
        .toggle-layer-btn {
            position: absolute;
            top: 55px;
            right: 25px;
            z-index: 101;

            display: flex;
            align-items: center;
            gap: 8px;

            padding: 10px 16px;
            background: #ffffff;
            color: #333;
            border: none;
            border-radius: 8px;

            font-size: 14px;
            font-weight: 600;
            cursor: pointer;

            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.15);
            transition: all 0.2s ease;
        }

        .toggle-layer-btn:hover {
            background: #f0f4ff;
            color: #020c07;
        }

        /* Panel Layer */
        #layer-panel {
            position: absolute;
            top: 105px;
            right: 25px;
            z-index: 100;

            width: 190px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);

            overflow: hidden;
            transition: all 0.25s ease;
        }

        /* Panel disembunyikan */
        #layer-panel.hidden {
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            pointer-events: none;
        }

        .home-map-btn {
            position: absolute;
            bottom: 10px;
            left: 30px;
            z-index: 99;

            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #ffffff;
            color: #333333;
            border: none;
            border-radius: 6px;

            font-size: 20px;
            cursor: pointer;

            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.2s ease;
        }

        .home-map-btn:hover {
            background: linear-gradient(160deg, #052e16, #020c07);
            color: #ffffff;
        }

        .btn-export {
            position: absolute;
            bottom: 60px;
            left: 30px;
            z-index: 99;

            width: 42px;
            height: 42px;

            display: flex;
            align-items: center;
            justify-content: center;

            background: #ffffff;
            color: #333333;
            border: none;
            border-radius: 6px;

            font-size: 20px;
            cursor: pointer;

            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
            transition: all 0.2s ease;
        }

        .btn-export:hover {
            background: linear-gradient(160deg, #052e16, #020c07);
            color: #ffffff;
        }

        .logo-malut-map {
            position: absolute;
            bottom: 10px;
            right: 25px;
            z-index: 99;

            width: 30px;
            height: auto;
            object-fit: contain;
        }

        .layer-search {
            position: relative;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .layer-search input {
            width: 100%;
            padding: 9px 35px 9px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
            font-size: 13px;
        }

        .layer-search input:focus {
            border-color: linear-gradient(160deg, #052e16, #020c07);
        }

        .layer-search i {
            position: absolute;
            right: 22px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
        }

        .select-all-layer {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            font-size: 13px;
            font-weight: 600;
        }

        .select-all-layer input,
        .layer-item input {
            cursor: pointer;
        }

        .select-all-layer label {
            cursor: pointer;
            margin: 0;
        }

        .toggle-layer-btn {
            background: linear-gradient(135deg, #052e16, #020c07);
            color: #fff;
            border: 1px solid #166534;
        }

        #layer-panel {
            background: linear-gradient(160deg, #052e16, #020c07);
            color: #fff;
            border: 1px solid #166534;
        }

        .layer-header,
        .select-all-layer {
            background: rgba(0, 0, 0, 0.2);
            color: #fff;
        }

        .layer-item:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.12);
        }

        .di-option {
            background: linear-gradient(160deg, #052e16, #020c07);
            color: #fff;
            border: 1px solid #166534;
        }

        .di-option:hover {
            filter: brightness(4.15);
        }

        .btn-pilih-di {
            background: #fff;
            color: #052e16;
            border: 1px solid #166534;
        }

        .btn-pilih-di:hover {
            background: linear-gradient(160deg, #052e16, #020c07);
            color: #fff;
            border: 1px solid #166534;
        }
    </style>
    <link rel="stylesheet" href="https://js.arcgis.com/4.32/@arcgis/core/assets/esri/themes/light/main.css">
    <main class="main users chart-page" id="skip-target">
        <div class="container">
            <div class="tombol-row-atas grid grid-cols-2 items-center px-3 py-1">

                <!-- Kolom Kiri: Back to Home -->
                <div class="flex justify-start">
                    <a href="{{ url('/') }}"
                        class="inline-flex items-center gap-1 rounded bg-gray-700 px-2 py-0.5 text-[10px]  font-extrabold text-white shadow-sm transition hover:bg-gray-800">
                        <i class="bi bi-house-door-fill"></i>
                        Back to Home
                    </a>
                </div>

                <!-- Kolom Kanan: Pilih DI -->
                <div class="flex justify-end">
                    <button type="button" id="btn-pilih-di"
                        class="btn-pilih-di inline-flex items-center gap-1 rounded px-2 py-0.5 text-[10px] font-extrabold shadow-sm transition">

                        <i class="bi bi-map"></i>
                        Pilih Daerah Irigasi
                    </button>
                </div>

            </div>
            <!-- Modal Pilih Daerah Irigasi -->
            <div id="modal-pilih-di" class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/50 p-4">

                <div class="w-full max-w-md rounded-xl bg-white shadow-2xl">

                    <!-- Header -->
                    <div class="flex items-center justify-between border-b px-5 py-4">
                        <div>
                            <h3 class="text-base font-bold text-gray-800">
                                Pilih Daerah Irigasi
                            </h3>
                            <p class="mt-1 text-xs text-gray-500">
                                Pilih wilayah yang ingin ditampilkan.
                            </p>
                        </div>

                        <button type="button" id="btn-close-di"
                            class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-700">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="grid grid-cols-3 gap-3 p-5">
                        <!-- DI Gane Timur -->
                        <button type="button" data-value="gane-timur"
                            class="di-option flex flex-col items-center justify-center gap-3 rounded-xl p-4 text-center text-white shadow-md transition hover:brightness-110 hover:shadow-lg"
                            data-di="gane-timur"
                            style="background: linear-gradient(160deg, #052e16, #020c07); color: #fff; border: 1px solid #166534;">

                            <i class="bi bi-geo-alt-fill text-2xl"></i>
                            <span class="text-xs font-bold">DI Gane Timur</span>
                        </button>

                        <!-- DI Wayamli -->
                        <button type="button" data-value="wayamli"
                            class="di-option flex flex-col items-center justify-center gap-3 rounded-xl p-4 text-center text-white shadow-md transition hover:brightness-110 hover:shadow-lg"
                            data-di="wayamli"
                            style="background: linear-gradient(160deg, #052e16, #020c07); color: #fff; border: 1px solid #166534;">

                            <i class="bi bi-geo-alt-fill text-2xl"></i>
                            <span class="text-xs font-bold">DI Wayamli</span>
                        </button>

                        <!-- DI AHA -->
                        <button type="button" data-value="aha"
                            class="di-option flex flex-col items-center justify-center gap-3 rounded-xl p-4 text-center text-white shadow-md transition hover:brightness-110 hover:shadow-lg"
                            data-di="aha"
                            style="background: linear-gradient(160deg, #052e16, #020c07); color: #fff; border: 1px solid #166534;">

                            <i class="bi bi-geo-alt-fill text-2xl"></i>
                            <span class="text-xs font-bold">DI AHA</span>
                        </button>

                    </div>

                    <!-- Footer -->
                    <div class="flex justify-end border-t px-5 py-3">
                        <button type="button" id="btn-batal-di"
                            class="rounded-lg bg-gray-100 px-4 py-2 text-xs font-semibold text-gray-600 hover:bg-gray-200">
                            Batal
                        </button>
                    </div>

                </div>
            </div>
            <!-- Tombol Toggle Layer -->
            <button type="button" id="toggle-layer-btn" class="toggle-layer-btn">
                <i class="bi bi-chevron-double-up"></i> Sembunyikan Layer
            </button>

            <!-- Panel Daftar Layer -->
            <div id="layer-panel">
                <div class="layer-header">
                    <strong>Daftar Layer</strong>
                </div>

                <div class="layer-search">
                    <input type="text" id="search-layer" placeholder="Cari nama layer..." autocomplete="off">
                    <i class="bi bi-search"></i>
                </div>
                <div class="select-all-layer">
                    <input type="checkbox" id="select-all-layer">
                    <label for="select-all-layer">Pilih Semua Layer</label>
                </div>
                <div id="layer-list"></div>
            </div>

            <div id="viewDiv" style="height: 100vh; width: 100%;"></div>
            @include('frontend.includes.export-peta')
        </div>
        <button type="button" id="btn-open-export" class="btn-export ">
            <i class="bi bi-file-earmark-pdf"></i>

        </button>
        <button type="button" id="home-map-btn" class="home-map-btn" title="Kembali ke tampilan awal">
            <i class="bi bi-arrow-clockwise"></i>
        </button>

        <img src="{{ asset('assets/landing/logo-malut.webp') }}" alt="Logo Maluku Utara" class="logo-malut-map">
    </main>
    <script>
        const modalPilihDI = document.getElementById('modal-pilih-di');

        // Fungsi tutup modal
        function closeModalDI() {
            modalPilihDI.classList.add('hidden');
            modalPilihDI.classList.remove('flex');
        }

        // Tombol X
        document.getElementById('btn-close-di')
            .addEventListener('click', closeModalDI);

        // Tombol Batal
        document.getElementById('btn-batal-di')
            .addEventListener('click', closeModalDI);

        // Klik area luar modal
        modalPilihDI.addEventListener('click', function(e) {
            if (e.target === modalPilihDI) {
                closeModalDI();
            }
        });
        document.getElementById('btn-pilih-di').addEventListener('click', function() {
            modalPilihDI.classList.remove('hidden');
            modalPilihDI.classList.add('flex');
        });

        // Tutup modal saat klik area luar
        modalPilihDI.addEventListener('click', function(e) {
            if (e.target === modalPilihDI) {
                modalPilihDI.classList.add('hidden');
                modalPilihDI.classList.remove('flex');
            }
        });

        // Pilih DI
        document.querySelectorAll('.di-option').forEach(button => {
            button.addEventListener('click', function() {
                const selectedDI = this.dataset.value;

                console.log('DI dipilih:', selectedDI);

                modalPilihDI.classList.add('hidden');
                modalPilihDI.classList.remove('flex');
            });
        });
        const toggleLayerBtn = document.getElementById('toggle-layer-btn');
        const layerPanel = document.getElementById('layer-panel');

        toggleLayerBtn.addEventListener('click', function() {

            layerPanel.classList.toggle('hidden');

            if (layerPanel.classList.contains('hidden')) {
                this.innerHTML = `
            <i class="bi bi-chevron-double-down"></i>
            Tampilkan Layer
        `;
            } else {
                this.innerHTML = `
            <i class="bi bi-chevron-double-up"></i>
            Sembunyikan Layer
        `;
            }

        });

        // exportpdf
        const exportPanel = document.getElementById('export-peta-panel');

        document.getElementById('btn-open-export')
            .addEventListener('click', () => {
                exportPanel.classList.remove('hidden');
            });

        document.getElementById('close-export-peta')
            .addEventListener('click', () => {
                exportPanel.classList.add('hidden');
            });
    </script>
    <script type="module">
        // ==========================================
        // 1. IMPORT ARCGIS SDK
        // ==========================================
        import Map from "https://js.arcgis.com/4.32/@arcgis/core/Map.js";
        import MapView from "https://js.arcgis.com/4.32/@arcgis/core/views/MapView.js";
        import GraphicsLayer from "https://js.arcgis.com/4.32/@arcgis/core/layers/GraphicsLayer.js";
        import Graphic from "https://js.arcgis.com/4.32/@arcgis/core/Graphic.js";
        import Polygon from "https://js.arcgis.com/4.32/@arcgis/core/geometry/Polygon.js";
        import Point from "https://js.arcgis.com/4.32/@arcgis/core/geometry/Point.js";
        import Polyline from "https://js.arcgis.com/4.32/@arcgis/core/geometry/Polyline.js";
        import {
            initExportManager
        } from '/assets/js/map-export/export-manager.js';
        // import Map from "https://js.arcgis.com/4.31/@arcgis/core/Map.js";
        // import MapView from "https://js.arcgis.com/4.31/@arcgis/core/views/MapView.js";
        // import GraphicsLayer from "https://js.arcgis.com/4.31/@arcgis/core/layers/GraphicsLayer.js";
        // import Graphic from "https://js.arcgis.com/4.31/@arcgis/core/Graphic.js";
        // import Polygon from "https://js.arcgis.com/4.31/@arcgis/core/geometry/Polygon.js";
        // import Point from "https://js.arcgis.com/4.31/@arcgis/core/geometry/Point.js";
        // import Polyline from "https://js.arcgis.com/4.31/@arcgis/core/geometry/Polyline.js";


        // ==========================================
        // 2. KONFIGURASI PETA
        // ==========================================

        const map = new Map({
            basemap: "gray-vector"

        });

        // const view = new MapView({
        //     container: "viewDiv",
        //     map: map,
        //     center: [109.35, -0.08],
        //     zoom: 11,
        //     popupEnabled: true
        // });
        const view = new MapView({
            container: "viewDiv",
            map: map,
            center: [127.793541, 0.698676],
            zoom: 7,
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

        // const activeLayers = getVisibleLayers(layerObjects);
        // const mapImage = await captureMap(view, 'high');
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
        function getAttribute(attributes, fieldName) {
            const key = Object.keys(attributes).find(
                key => key.toLowerCase() === fieldName.toLowerCase()
            );

            const value = key !== undefined ? attributes[key] : null;

            return value !== null && value !== undefined && value !== '' ?
                value :
                '-';
        }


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
                    let popupContent;

                    // =========================
                    // POLYGON
                    // =========================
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

                        popupContent = `
                    <div class="irigasi-popup">

                        <div class="popup-row">
                            <span>Layer Name</span>
                            <strong>${escapeHTML(item.name)}</strong>
                        </div>

                        <div class="popup-row">
                            <span>Nama DI</span>
                            <strong>${escapeHTML(getAttribute(attributes, 'NAMA_DI'))}</strong>
                        </div>

                        <div class="popup-row">
                            <span>Luas CEA</span>
                            <strong>${escapeHTML(getAttribute(attributes, 'LUAS_CEA'))}</strong>
                        </div>

                        <div class="popup-row">
                            <span>Luas HA</span>
                            <strong>${escapeHTML(getAttribute(attributes, 'LUAS_HA'))}</strong>
                        </div>

                        <div class="popup-row">
                            <span>Keterangan</span>
                            <strong>${escapeHTML(getAttribute(attributes, 'KET'))}</strong>
                        </div>

                    </div>
                `;
                    }

                    // =========================
                    // POLYLINE
                    // =========================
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

                        popupContent = `
                    <div class="irigasi-popup">

                        <div class="popup-row">
                            <span>Layer Name</span>
                            <strong>${escapeHTML(item.name)}</strong>
                        </div>

                        <div class="popup-row">
                            <span>Nama DI</span>
                            <strong>${escapeHTML(getAttribute(attributes, 'Nama_DI'))}</strong>
                        </div>

                        <div class="popup-row">
                            <span>Nama Saluran</span>
                            <strong>${escapeHTML(getAttribute(attributes, 'NAME'))}</strong>
                        </div>

                        <div class="popup-row">
                            <span>Panjang Saluran</span>
                            <strong>${escapeHTML(getAttribute(attributes, 'Panjang_m'))} m</strong>
                        </div>

                    </div>
                `;
                    }

                    // Geometry tidak dikenal
                    else {
                        console.warn("Geometry tidak dikenali:", feature);
                        return;
                    }

                    // Buat Graphic dengan popup
                    const graphic = new Graphic({
                        geometry: arcgisGeometry,
                        attributes: attributes,
                        symbol: symbol,

                        popupTemplate: {
                            title: "Informasi Layer Irigasi",
                            content: popupContent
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
                        updateSelectAllState();
                        return;
                    }

                    checkbox.disabled = true;

                    try {
                        if (!item.loaded) {
                            await item.load();
                            item.loaded = true;
                        }

                        item.layer.visible = true;
                        updateSelectAllState();
                    } catch (error) {
                        console.error(
                            "Gagal memuat layer " + item.name,
                            error
                        );

                        checkbox.checked = false;
                        item.layer.visible = false;

                    } finally {
                        checkbox.disabled = false;
                        updateSelectAllState();
                    }
                });

                row.appendChild(checkbox);
                row.appendChild(label);

                layerList.appendChild(row);
            });

            // Terapkan kembali pencarian setelah daftar layer dirender
            filterLayerList();
            updateSelectAllState();
        }

        function filterLayerList() {
            const searchLayer = document.getElementById("search-layer");

            if (!searchLayer) return;

            const keyword = searchLayer.value.toLowerCase().trim();

            document.querySelectorAll("#layer-list .layer-item").forEach(item => {
                const layerName = item.querySelector(".layer-name")
                    .textContent.toLowerCase();

                item.style.display = layerName.includes(keyword) ? "" : "none";
            });
        }
        const selectAllLayer = document.getElementById("select-all-layer");

        // Select All
        selectAllLayer?.addEventListener("change", async function() {
            const checked = this.checked;
            this.disabled = true;

            try {
                for (const item of layerObjects) {
                    if (checked && !item.loaded) {
                        await item.load();
                        item.loaded = true;
                    }

                    item.layer.visible = checked;
                }

                renderLayerPanel();

            } catch (error) {
                console.error("Gagal mengubah visibility layer:", error);
            } finally {
                this.disabled = false;
                updateSelectAllState();
            }
        });

        // Update status Select All
        function updateSelectAllState() {
            const selectAll = document.getElementById("select-all-layer");

            if (!selectAll) return;

            const total = layerObjects.length;
            const visible = layerObjects.filter(item => item.layer.visible).length;

            selectAll.checked = total > 0 && visible === total;
            selectAll.indeterminate = visible > 0 && visible < total;
        }

        // Event pencarian
        document.getElementById("search-layer")?.addEventListener("input", filterLayerList);
        // ==========================================
        // 12. INISIALISASI
        // ==========================================
        await view.when();
        // Tombol Home
        const homeMapBtn = document.getElementById('home-map-btn');

        homeMapBtn.addEventListener('click', function() {
            view.goTo({
                center: [127.793541, 0.698676],
                zoom: 7
            }, {
                duration: 1000
            });
        });
        // Atur posisi tombol Zoom In dan Zoom Out
        view.ui.move("zoom", "top-left");
        // Koordinat masing-masing daerah irigasi
        const koordinatDI = {
            'gane-timur': {
                center: [127.8353936921448, -0.12272946736552084],
                zoom: 13
            },
            'wayamli': {
                center: [128.46350098297438, 1.0454712928614711],
                zoom: 13
            },
            'aha': {
                center: [128.28402068886965, 2.118122193209142],
                zoom: 13
            }
        };

        // Event klik tombol DI
        document.querySelectorAll('.di-option').forEach(button => {
            button.addEventListener('click', async function() {
                const namaDI = this.dataset.di;
                const tujuan = koordinatDI[namaDI];

                if (!tujuan) {
                    console.error('Koordinat DI tidak ditemukan:', namaDI);
                    return;
                }

                try {
                    await view.goTo({
                        center: tujuan.center,
                        zoom: tujuan.zoom
                    }, {
                        duration: 1500
                    });

                    // Tutup modal setelah berpindah lokasi
                    const modalPilihDI = document.getElementById('modal-pilih-di');

                    modalPilihDI.classList.add('hidden');
                    modalPilihDI.classList.remove('flex');

                } catch (error) {
                    if (error.name !== 'AbortError') {
                        console.error('Gagal berpindah lokasi:', error);
                    }
                }
            });
        });
        // Load layer dinamis
        try {
            await loadDynamicLayers();
        } catch (error) {
            console.error("Gagal memuat layer dinamis:", error);
        }

        // Render layer
        renderLayerPanel();
        initExportManager(view, layerObjects);

        console.log("Export PDF berhasil diinisialisasi.");
        console.log("WebGIS berhasil diinisialisasi.");

        console.log("Basemap:", map.basemap.id);
    </script>
@endsection
