@extends('dashboard-static.layout')

@section('title', 'Manajemen SHP')

@section('content')

    <div class="shp-page">

        {{-- HEADER --}}
        <div class="shp-header">
            <div>
                <div class="shp-breadcrumb">
                    Dashboard <span>/</span> Manajemen SHP
                </div>

                <h4>Data Survey Saluran</h4>
                <p>Kelola file spasial hasil pendataan dan survei kondisi saluran irigasi.</p>
            </div>

            <a href="{{ route('HalamanTambahSHP') }}" class="shp-btn-primary">
                <i class="bi bi-plus-lg"></i>
                Tambah File SHP
            </a>
        </div>

        {{-- NOTIFICATION --}}
        @if (session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-circle me-2"></i>
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                Periksa kembali data yang dikirim.
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- TABLE --}}
        <div class="shp-card">

            <div class="shp-card-header">
                <div>
                    <h5>Daftar File SHP</h5>
                    <p>Daftar file spasial yang telah diunggah ke sistem.</p>
                </div>

                <div class="shp-search">
                    <i class="bi bi-search"></i>
                    <input type="text" id="searchSHP" placeholder="Cari nama file...">
                </div>
            </div>

            <div class="shp-table-wrapper">
                <table class="shp-table" id="tableSHP">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama File</th>
                            <th>Daerah Irigasi</th>
                            <th>Kategori</th>
                            <th>Warna</th>

                            <th>Tanggal Upload</th>
                            <th>Jenis Data</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($gis_layer as $index => $layer)
                            @php
                                $layerColor = $layer->color ?? [46, 135, 48, 0.5];

                                if (!is_array($layerColor) || count($layerColor) !== 4) {
                                    $layerColor = [46, 135, 48, 0.5];
                                }

                                $colorHex = sprintf('#%02x%02x%02x', $layerColor[0], $layerColor[1], $layerColor[2]);
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                {{-- NAMA --}}
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-file-earmark-code text-success"></i>
                                        <span class="fw-semibold">
                                            {{ $layer->name }}
                                        </span>
                                    </div>
                                </td>

                                {{-- DAERAH IRIGASI --}}
                                <td>
                                    {{ ucwords(str_replace('-', ' ', $layer->irrigation_area)) }}
                                </td>

                                {{-- KATEGORI --}}
                                <td>
                                    {{ ucfirst($layer->category) }}
                                </td>

                                {{-- WARNA --}}
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="shp-color-indicator"
                                            style="background-color: rgba({{ implode(',', $layerColor) }});">
                                        </span>

                                        <small class="shp-color-text">
                                            {{ $colorHex }}
                                        </small>
                                    </div>
                                </td>

                                {{-- TANGGAL --}}
                                <td>
                                    {{ $layer->created_at?->format('d-m-Y H:i') ?? '-' }}
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success">
                                        {{ ucfirst($layer->jenis_data) }}
                                    </span>
                                </td>
                                {{-- STATUS --}}
                                <td>
                                    <span class="badge bg-success-subtle text-success">
                                        {{ ucfirst($layer->status) }}
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td class="text-center">
                                    <div style="display: flex; justify-content: center; align-items: center; gap: 8px;">

                                        {{-- Tombol Lihat / Ganti Warna --}}
                                        <button type="button" class="btn btn-sm btn-outline-success btn-change-color"
                                            data-id="{{ $layer->id }}" data-name="{{ $layer->name }}"
                                            data-color="{{ json_encode($layer->color ?? [46, 135, 48, 0.5]) }}"
                                            title="Lihat / Ganti Warna">

                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                fill="currentColor" class="bi bi-pencil-fill" viewBox="0 0 16 16">
                                                <path
                                                    d="M12.854.146a.5.5 0 0 0-.707 0L10.5 1.793 14.207 5.5l1.647-1.646a.5.5 0 0 0 0-.708zm.646 6.061L9.793 2.5 3.293 9H3.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.207zm-7.468 7.468A.5.5 0 0 1 6 13.5V13h-.5a.5.5 0 0 1-.5-.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.5-.5V10h-.5a.5.5 0 0 1-.175-.032l-.179.178a.5.5 0 0 0-.11.168l-2 5a.5.5 0 0 0 .65.65l5-2a.5.5 0 0 0 .168-.11z" />
                                            </svg>
                                        </button>

                                        {{-- Tombol Hapus --}}
                                        <form action="{{ route('gis.layers.destroy', $layer->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus layer ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-delete" title="Hapus Layer">

                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" viewBox="0 0 16 16">
                                                    <path
                                                        d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="shp-empty">
                                        <div class="shp-empty-icon">
                                            <i class="bi bi-folder2-open"></i>
                                        </div>

                                        <h6>Belum Ada Data SHP</h6>

                                        <p>
                                            Belum terdapat file SHP aktif yang tersedia.
                                            Silakan tambahkan file untuk memulai pendataan.
                                        </p>

                                        <a href="{{ route('HalamanTambahSHP') }}" class="shp-btn-outline">
                                            <i class="bi bi-plus-lg"></i>
                                            Tambah File SHP
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="shp-card-footer">
                <span>Menampilkan {{ $gis_layer->count() }} data file SHP</span>
                <span>
                    <i class="bi bi-info-circle"></i>
                    Format data: GeoJSON / Shapefile
                </span>
            </div>

        </div>

    </div>


    {{-- ==========================================
    MODAL GANTI WARNA
    Diletakkan di luar foreach
========================================== --}}

    <dialog id="modalGantiWarna" class="color-dialog">

        <form id="formGantiWarna" method="POST"
            data-update-url="{{ route('gis.layers.color.update', ['gisLayer' => '__ID__']) }}">

            @csrf
            @method('PATCH')

            <div class="color-dialog-content">

                {{-- Header --}}
                <div class="color-dialog-header">
                    <div>
                        <h3 class="color-dialog-title">Ganti Warna Layer</h3>
                        <p class="color-dialog-description">
                            Atur warna dan transparansi layer GIS.
                        </p>
                    </div>

                    <button type="button" class="color-dialog-close" id="closeColorDialog">
                        &times;
                    </button>
                </div>

                {{-- Body --}}
                <div class="color-dialog-body">

                    <div class="color-field">
                        <label for="namaLayer">Nama Layer</label>
                        <input type="text" id="namaLayer" readonly>
                    </div>

                    <div class="color-field">
                        <label for="layerColor">Pilih Warna</label>
                        <input type="color" id="layerColor" value="#2e872f">
                    </div>

                    <div class="color-field">
                        <label for="layerOpacity">
                            Transparansi:
                            <span id="opacityValue">50%</span>
                        </label>

                        <input type="range" id="layerOpacity" min="0" max="100" value="50">
                    </div>

                    <div class="color-field">
                        <label>Preview Warna</label>

                        <div id="colorPreview" class="color-preview"></div>

                        <code id="colorRgbaText">[46, 135, 48, 0.5]</code>
                    </div>

                    <input type="hidden" name="color" id="layerColorRgba">

                </div>

                {{-- Footer --}}
                <div class="color-dialog-footer">
                    <button type="button" class="btn-dialog-cancel" id="cancelColorDialog">
                        Batal
                    </button>

                    <button type="submit" class="btn-dialog-save">
                        <i class="bi bi-check-lg"></i>
                        Simpan Warna
                    </button>
                </div>

            </div>
        </form>
    </dialog>

    <style>
        .btn-delete {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--dasher-divider, #e2e8f0);
            border-radius: 8px;
            background: var(--dasher-panel, #fff);
            color: var(--dasher-text, #d9042b);
            cursor: pointer;
        }

        .btn-delete:hover {
            background: var(--dasher-subtle, #f1f5f9);
        }

        /* CSS MODAL */
        /* Tombol aksi */
        .btn-change-color {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--dasher-divider, #e2e8f0);
            border-radius: 8px;
            background: var(--dasher-panel, #fff);
            color: var(--dasher-text, #475569);
            cursor: pointer;
        }

        .btn-change-color:hover {
            background: var(--dasher-subtle, #f1f5f9);
        }

        /* Dialog */
        .color-dialog {
            position: fixed;
            inset: 0;
            margin: auto;

            width: min(440px, calc(100% - 32px));
            max-width: 440px;
            max-height: calc(100% - 32px);
            overflow-y: auto;

            padding: 0;
            border: 1px solid var(--dasher-divider, #e2e8f0);
            border-radius: 14px;
            background: var(--dasher-panel, #fff);
            color: var(--dasher-text, #1e293b);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .18);
        }


        .color-dialog::backdrop {
            background: rgba(15, 23, 42, .55);
            backdrop-filter: blur(2px);
        }

        .color-dialog-content {
            width: 100%;
        }

        .color-dialog-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 20px;
            border-bottom: 1px solid var(--dasher-divider, #e2e8f0);
        }

        .color-dialog-title {
            font-size: 17px;
            font-weight: 700;
            margin: 0;
            color: var(--dasher-heading, #1e293b);
        }

        .color-dialog-description {
            margin: 5px 0 0;
            font-size: 12px;
            color: var(--dasher-muted, #64748b);
        }

        .color-dialog-close {
            border: none;
            background: transparent;
            font-size: 25px;
            cursor: pointer;
            color: inherit;
        }

        .color-dialog-body {
            display: grid;
            gap: 18px;
            padding: 20px;
        }

        .color-field {
            display: grid;
            gap: 8px;
        }

        .color-field label {
            font-size: 13px;
            font-weight: 600;
        }

        .color-field input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--dasher-divider, #e2e8f0);
            border-radius: 8px;
            background: var(--dasher-canvas, #f8fafc);
            color: inherit;
        }

        .color-field input[type="color"] {
            width: 65px;
            height: 40px;
            border: 1px solid var(--dasher-divider, #e2e8f0);
            border-radius: 8px;
            cursor: pointer;
        }

        .color-field input[type="range"] {
            width: 100%;
            accent-color: #27834b;
        }

        .color-preview {
            height: 48px;
            border-radius: 8px;
            border: 1px solid var(--dasher-divider, #e2e8f0);
        }

        .color-dialog-body code {
            font-size: 12px;
            color: var(--dasher-muted, #64748b);
        }

        .color-dialog-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 20px;
            border-top: 1px solid var(--dasher-divider, #e2e8f0);
        }

        .btn-dialog-cancel,
        .btn-dialog-save {
            padding: 9px 15px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-dialog-cancel {
            border: 1px solid var(--dasher-divider, #e2e8f0);
            background: transparent;
            color: inherit;
        }

        .btn-dialog-save {
            border: none;
            background: #27834b;
            color: white;
        }

        .btn-dialog-save:hover {
            background: #206b3e;
        }

        /* AKHIR CSS MODAL */
        /* =====================================
                                                                                                                   THEME
                                                                                                                ===================================== */

        .shp-page {
            --shp-bg: #f5f7fb;
            --shp-card: #ffffff;
            --shp-text: #202938;
            --shp-muted: #8490a2;
            --shp-border: #e8edf3;
            --shp-table-head: #f7f9fc;
            --shp-hover: #f8fafc;
            --shp-primary: #27864a;
            --shp-primary-hover: #1f703d;

            padding: 24px;
            color: var(--shp-text);
            background: var(--shp-bg);
            min-height: 100%;
            border-radius: 12px;
        }

        html[data-bs-theme="dark"] .shp-page,
        body[data-bs-theme="dark"] .shp-page,
        html.dark-mode .shp-page,
        body.dark-mode .shp-page {
            --shp-bg: #111827;
            --shp-card: #1f2937;
            --shp-text: #e5e7eb;
            --shp-muted: #9ca3af;
            --shp-border: #374151;
            --shp-table-head: #273449;
            --shp-hover: #293548;
            --shp-primary: #39a968;
            --shp-primary-hover: #2e955a;
        }

        /* HEADER */

        .shp-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 26px;
        }

        .shp-breadcrumb {
            font-size: 12px;
            color: var(--shp-muted);
            margin-bottom: 8px;
        }

        .shp-breadcrumb span {
            margin: 0 7px;
        }

        .shp-header h4 {
            font-size: 23px;
            font-weight: 700;
            margin: 0 0 7px;
            color: var(--shp-text);
        }

        .shp-header p {
            color: var(--shp-muted);
            font-size: 13px;
            margin: 0;
        }

        .shp-btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 17px;
            border-radius: 8px;
            background: var(--shp-primary);
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .shp-btn-primary:hover {
            background: var(--shp-primary-hover);
            color: #fff;
        }

        /* CARD */

        .shp-card {
            background: var(--shp-card);
            border: 1px solid var(--shp-border);
            border-radius: 11px;
            overflow: hidden;
        }

        .shp-card-header {
            padding: 21px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            border-bottom: 1px solid var(--shp-border);
        }

        .shp-card-header h5 {
            font-size: 15px;
            font-weight: 700;
            color: var(--shp-text);
            margin: 0 0 5px;
        }

        .shp-card-header p {
            font-size: 12px;
            color: var(--shp-muted);
            margin: 0;
        }

        .shp-search {
            position: relative;
            width: 240px;
            max-width: 100%;
        }

        .shp-search i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--shp-muted);
        }

        .shp-search input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 35px;
            border: 1px solid var(--shp-border);
            border-radius: 7px;
            background: var(--shp-bg);
            color: var(--shp-text);
            font-size: 12px;
        }

        /* TABLE */

        .shp-table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        .shp-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        .shp-table thead {
            background: var(--shp-table-head);
        }

        .shp-table th {
            padding: 14px 18px;
            color: var(--shp-muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
            border-bottom: 1px solid var(--shp-border);
        }

        .shp-table td {
            padding: 14px 18px;
            font-size: 13px;
            color: var(--shp-text);
            border-bottom: 1px solid var(--shp-border);
        }

        .shp-table tbody tr:hover {
            background: var(--shp-hover);
        }

        /* COLOR */

        .shp-color-indicator {
            display: inline-block;
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            border-radius: 5px;
            border: 1px solid var(--shp-border);
        }

        .shp-color-large {
            width: 32px;
            height: 32px;
        }

        .shp-color-text {
            color: var(--shp-muted);
            font-size: 11px;
        }

        .shp-color-preview-box {
            padding: 13px;
            border: 1px solid var(--shp-border);
            border-radius: 8px;
            background: var(--shp-bg);
        }

        .shp-color-preview-box>span {
            display: block;
            color: var(--shp-muted);
            font-size: 12px;
            margin-bottom: 10px;
        }

        .shp-modal-content {
            background: var(--shp-card);
            color: var(--shp-text);
            border: 1px solid var(--shp-border);
        }

        .shp-modal-content .modal-header,
        .shp-modal-content .modal-footer {
            border-color: var(--shp-border);
        }

        .shp-modal-content .modal-title {
            color: var(--shp-text);
            font-size: 15px;
            font-weight: 700;
        }

        .shp-modal-content .form-label {
            color: var(--shp-text);
            font-size: 12px;
            font-weight: 600;
        }

        .shp-modal-content .form-control {
            background-color: var(--shp-bg);
            border-color: var(--shp-border);
            color: var(--shp-text);
        }

        /* FOOTER */

        .shp-card-footer {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 14px 20px;
            color: var(--shp-muted);
            font-size: 11px;
        }

        /* EMPTY */

        .shp-empty {
            padding: 55px 20px;
            text-align: center;
            max-width: 480px;
            margin: auto;
        }

        .shp-empty-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 17px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            background: rgba(39, 134, 74, .10);
            color: var(--shp-primary);
            font-size: 29px;
        }

        .shp-empty h6 {
            font-size: 15px;
            font-weight: 700;
            color: var(--shp-text);
        }

        .shp-empty p {
            color: var(--shp-muted);
            font-size: 12px;
            line-height: 1.7;
            margin-bottom: 18px;
        }

        .shp-btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            border: 1px solid var(--shp-primary);
            color: var(--shp-primary);
            padding: 9px 14px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .shp-btn-outline:hover {
            background: var(--shp-primary);
            color: #fff;
        }

        @media(max-width: 600px) {
            .shp-page {
                padding: 14px;
            }

            .shp-header h4 {
                font-size: 20px;
            }

            .shp-search {
                width: 100%;
            }

            .shp-card-footer {
                flex-direction: column;
            }
        }
    </style>


    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const modal = document.getElementById('modalGantiWarna');
            const form = document.getElementById('formGantiWarna');

            const namaLayer = document.getElementById('namaLayer');
            const layerColor = document.getElementById('layerColor');
            const layerOpacity = document.getElementById('layerOpacity');

            const opacityValue = document.getElementById('opacityValue');
            const colorPreview = document.getElementById('colorPreview');
            const colorRgbaText = document.getElementById('colorRgbaText');
            const colorRgbaInput = document.getElementById('layerColorRgba');

            let currentColor = [46, 135, 48, 0.5];

            function hexToRgb(hex) {
                return [
                    parseInt(hex.substring(1, 3), 16),
                    parseInt(hex.substring(3, 5), 16),
                    parseInt(hex.substring(5, 7), 16)
                ];
            }

            function updateColor() {
                const rgb = hexToRgb(layerColor.value);
                const alpha = Number(layerOpacity.value) / 100;

                currentColor = [...rgb, alpha];

                const rgba = `rgba(${rgb.join(', ')}, ${alpha})`;

                colorPreview.style.backgroundColor = rgba;
                colorRgbaText.textContent = JSON.stringify(currentColor);
                colorRgbaInput.value = JSON.stringify(currentColor);
                opacityValue.textContent = `${layerOpacity.value}%`;
            }

            document.querySelectorAll('.btn-change-color').forEach(button => {
                button.addEventListener('click', function() {

                    let color;

                    try {
                        color = JSON.parse(this.dataset.color);
                    } catch (error) {
                        color = [46, 135, 48, 0.5];
                    }

                    if (!Array.isArray(color) || color.length !== 4) {
                        color = [46, 135, 48, 0.5];
                    }

                    currentColor = color;

                    namaLayer.value = this.dataset.name;

                    layerColor.value = '#' + color.slice(0, 3)
                        .map(value => Math.round(Number(value))
                            .toString(16).padStart(2, '0'))
                        .join('');

                    layerOpacity.value = Math.round(Number(color[3]) * 100);

                    const updateUrl = form.dataset.updateUrl;
                    form.action = updateUrl.replace(
                        '__ID__',
                        encodeURIComponent(this.dataset.id)
                    );

                    updateColor();
                    modal.showModal();
                });
            });

            layerColor.addEventListener('input', updateColor);
            layerOpacity.addEventListener('input', updateColor);

            document.getElementById('closeColorDialog').addEventListener('click', () => {
                modal.close();
            });

            document.getElementById('cancelColorDialog').addEventListener('click', () => {
                modal.close();
            });

            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.close();
                }
            });

            form.addEventListener('submit', function() {
                updateColor();

                const button = form.querySelector('[type="submit"]');
                button.disabled = true;
                button.textContent = 'Menyimpan...';
            });

        });



        // search js
        // =====================================
        // PENCARIAN DATA SHP
        // =====================================

        const searchInput = document.getElementById('searchSHP');
        const table = document.getElementById('tableSHP');

        if (searchInput && table) {
            searchInput.addEventListener('input', function() {

                const keyword = this.value.toLowerCase().trim();
                const rows = table.querySelectorAll('tbody tr');

                rows.forEach(row => {
                    // Abaikan baris empty state
                    const nameCell = row.querySelector('td:nth-child(2)');

                    if (!nameCell) return;

                    const fileName = nameCell.textContent.toLowerCase();

                    row.style.display = fileName.includes(keyword) ? '' : 'none';
                });
            });
        }
        // akhir search js
    </script>

@endsection
