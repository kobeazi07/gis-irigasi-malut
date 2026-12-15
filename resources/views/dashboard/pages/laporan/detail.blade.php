@extends('dashboard-static.layout')

@section('title', 'Detail Laporan Kerusakan')

@section('content')
    <div class="detail-page">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        {{-- HEADER --}}
        <div class="detail-header">
            <div>
                <div class="detail-breadcrumb">
                    Dashboard <span>/</span> Manajemen Laporan <span>/</span> Detail
                </div>
                <h4>Detail Laporan Kerusakan</h4>
                <p>Informasi lengkap laporan kerusakan saluran irigasi.</p>
                @php
                    $status = $laporan->status?->value;

                    $badgeClass = match ($status) {
                        'diterima' => 'bg-primary-subtle text-primary',
                        'diproses' => 'bg-warning-subtle text-warning',
                        'selesai' => 'bg-success-subtle text-success',
                        default => 'bg-secondary-subtle text-secondary',
                    };

                    $statusLabel = match ($status) {
                        'diterima' => 'Diterima',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                        default => 'Belum Ada Status',
                    };
                @endphp
                <span class="badge {{ $badgeClass }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <a href="{{ route('AdminLaporan') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>


        </div>

        {{-- INFORMASI UTAMA --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <div>
                    <h5>Informasi Laporan</h5>
                    <p>Identitas dan informasi pelaporan kerusakan.</p>
                </div>

                <button type="button" class="btn-response" id="btnBukaRespons">
                    <i class="bi bi-reply"></i>
                    Perbarui Progres
                </button>
                {{-- MODAL RESPONS LAPORAN --}}
                {{-- DIALOG RESPONS LAPORAN --}}
                <dialog id="dialogResponsLaporan" class="response-dialog">

                    <form action="{{ route('AdminLaporan.Respons', $laporan->id) }}" method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="response-header">
                            <div>
                                <h5>Perbarui Progres</h5>
                                <p>{{ $laporan->nomor_pelaporan }}</p>
                            </div>

                            <button type="button" class="btn-close-dialog" id="btnTutupRespons" aria-label="Tutup">
                                &times;
                            </button>
                        </div>

                        <div class="response-body">

                            {{-- TINDAK LANJUT --}}
                            <div class="response-form-group">
                                <label for="tindak_lanjut">Tindak Lanjut</label>

                                <textarea name="tindak_lanjut" id="tindak_lanjut" rows="5"
                                    placeholder="Tuliskan tindak lanjut penanganan laporan..." required>{{ old('tindak_lanjut', $laporan->tindak_lanjut) }}</textarea>

                                @error('tindak_lanjut')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            {{-- STATUS --}}
                            <div class="response-form-group">
                                <label for="status">Status Laporan</label>

                                <select name="status" id="status" required>
                                    <option value="">Pilih Status</option>

                                    <option value="diproses" @selected(old('status', $laporan->status?->value) === 'diproses')>
                                        Diproses
                                    </option>

                                    <option value="selesai" @selected(old('status', $laporan->status?->value) === 'selesai')>
                                        Selesai
                                    </option>
                                </select>

                                @error('status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <div class="response-footer">
                            <button type="button" class="btn-cancel-dialog" id="btnBatalRespons">
                                Batal
                            </button>

                            <button type="submit" class="btn-submit-response">
                                <i class="bi bi-save"></i>
                                Simpan Progres
                            </button>
                        </div>

                    </form>
                </dialog>

            </div>

            <div class="detail-grid">
                <div class="detail-item">
                    <label>Nomor Pelaporan</label>
                    <strong>{{ $laporan->nomor_pelaporan }}</strong>
                </div>

                <div class="detail-item">
                    <label>Jenis Kerusakan</label>
                    <strong>{{ ucfirst($laporan->jenis_kerusakan?->value ?? '-') }}</strong>
                </div>

                <div class="detail-item">
                    <label>Nama Pelapor</label>
                    <strong>{{ $laporan->nama_pelapor }}</strong>
                </div>

                <div class="detail-item">
                    <label>Nomor Telepon</label>
                    <strong>{{ $laporan->nomor_telepon }}</strong>
                </div>

                <div class="detail-item">
                    <label>Daerah Irigasi</label>
                    <strong>{{ $laporan->nama_daerah_irigasi }}</strong>
                </div>

                <div class="detail-item">
                    <label>Lokasi Kerusakan</label>
                    <strong>{{ $laporan->lokasi ?: '-' }}</strong>
                </div>

                @if ($laporan->lintang !== null && $laporan->bujur !== null)
                    <div class="detail-item">
                        <label>Koordinat Lokasi</label>
                        <strong>{{ $laporan->lintang }}, {{ $laporan->bujur }}</strong>
                    </div>
                @endif

                <div class="detail-item full">
                    <label>Keterangan</label>
                    <p>{{ $laporan->keterangan ?: '-' }}</p>
                </div>

                <div class="detail-item full">
                    <label>Tindak Lanjut</label>
                    <p>{{ $laporan->tindak_lanjut ?: 'Belum ada tindak lanjut.' }}</p>
                </div>

                <div class="detail-item">
                    <label>Tanggal Pelaporan</label>
                    <strong>
                        {{ $laporan->dibuat_pada?->format('d F Y, H:i') ?? '-' }}
                    </strong>
                </div>
            </div>
        </div>

        {{-- DETAIL TEKNIS SALURAN --}}
        <div class="detail-card">
            <div class="detail-card-header">
                <div>
                    <h5>Detail Teknis Saluran</h5>
                    <p>Informasi kondisi dan dimensi kerusakan saluran.</p>
                </div>
            </div>

            @forelse ($d_laporan as $detail)
                <div class="detail-grid">

                    <div class="detail-item">
                        <label>Tipe Pasangan Saluran</label>
                        <strong>{{ $detail->tipe_pasangan_saluran ?: '-' }}</strong>
                    </div>

                    <div class="detail-item">
                        <label>Panjang Kerusakan</label>
                        <strong>
                            {{ $detail->panjang_kerusakan_meter ?? '-' }} meter
                        </strong>
                    </div>

                    <div class="detail-section-title">
                        Dimensi Penampang 1
                    </div>

                    @foreach (['a1_cm' => 'A1', 'b1_cm' => 'B1', 'c1_cm' => 'C1', 'd1_cm' => 'D1', 'e1_cm' => 'E1'] as $field => $label)
                        <div class="detail-item">
                            <label>{{ $label }}</label>
                            <strong>{{ $detail->$field !== null ? $detail->$field . ' cm' : '-' }}</strong>
                        </div>
                    @endforeach

                    <div class="detail-section-title">
                        Dimensi Penampang 2
                    </div>

                    @foreach (['a2_cm' => 'A2', 'b2_cm' => 'B2', 'c2_cm' => 'C2', 'd2_cm' => 'D2', 'e2_cm' => 'E2'] as $field => $label)
                        <div class="detail-item">
                            <label>{{ $label }}</label>
                            <strong>{{ $detail->$field !== null ? $detail->$field . ' cm' : '-' }}</strong>
                        </div>
                    @endforeach

                    <div class="detail-section-title">
                        Dimensi Tambahan
                    </div>

                    <div class="detail-item">
                        <label>LD</label>
                        <strong>{{ $detail->ld_cm !== null ? $detail->ld_cm . ' cm' : '-' }}</strong>
                    </div>

                    <div class="detail-item">
                        <label>TD</label>
                        <strong>{{ $detail->td_cm !== null ? $detail->td_cm . ' cm' : '-' }}</strong>
                    </div>

                </div>
            @empty
                <div class="detail-empty">
                    Belum ada data teknis saluran.
                </div>
            @endforelse
        </div>

        {{-- DOKUMENTASI FOTO --}}

        <div class="detail-card">
            <div class="detail-card-header">
                <div>
                    <h5>Dokumentasi Foto</h5>
                    <p>Foto kondisi kerusakan yang dilampirkan pelapor.</p>
                </div>

                <span class="photo-count">
                    {{ $foto_laporan->count() }} Foto
                </span>
            </div>

            @if ($foto_laporan->isNotEmpty())
                <div class="photo-grid">
                    @foreach ($foto_laporan as $foto)
                        @php
                            $urlFoto = Storage::disk('public')->url($foto->jalur_berkas);

                        @endphp

                        <div class="photo-item">
                            <a href="{{ $urlFoto }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ $urlFoto }}" alt="Dokumentasi laporan {{ $loop->iteration }}"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}';">
                            </a>

                            <div class="photo-info">
                                <span>Dokumentasi {{ $loop->iteration }}</span>

                                @if ($foto->lintang !== null && $foto->bujur !== null)
                                    <small>
                                        {{ $foto->lintang }}, {{ $foto->bujur }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="detail-empty">
                    Belum ada dokumentasi foto.
                </div>
            @endif
        </div>

    </div>


    <style>
        /* Tombol respons */
        .btn-response {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            border: none;
            border-radius: 8px;
            background: #27864a;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-response:hover {
            background: #1e6d3b;
        }

        /* Dialog */
        .response-dialog {
            width: min(500px, calc(100% - 30px));
            max-width: 500px;
            padding: 0;
            border: none;
            border-radius: 14px;
            background: #fff;
            color: #202938;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        }

        .response-dialog::backdrop {
            background: rgba(15, 23, 42, .55);
            backdrop-filter: blur(3px);
        }

        .response-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 20px 22px;
            border-bottom: 1px solid #e8edf3;
        }

        .response-header h5 {
            margin: 0 0 5px;
            font-size: 17px;
            font-weight: 700;
        }

        .response-header p {
            margin: 0;
            color: #8490a2;
            font-size: 12px;
        }

        .btn-close-dialog {
            border: none;
            background: transparent;
            color: #8490a2;
            font-size: 26px;
            cursor: pointer;
        }

        .response-body {
            padding: 22px;
        }

        .response-form-group {
            margin-bottom: 18px;
        }

        .response-form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .response-form-group textarea,
        .response-form-group select {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #dce2ea;
            border-radius: 8px;
            background: #fff;
            color: #202938;
            font-size: 13px;
            outline: none;
        }

        .response-form-group textarea {
            resize: vertical;
        }

        .response-form-group textarea:focus,
        .response-form-group select:focus {
            border-color: #27864a;
            box-shadow: 0 0 0 3px rgba(39, 134, 74, .1);
        }

        .response-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 16px 22px;
            border-top: 1px solid #e8edf3;
        }

        .btn-cancel-dialog,
        .btn-submit-response {
            padding: 10px 15px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-cancel-dialog {
            background: #f1f3f5;
            color: #495057;
        }

        .btn-submit-response {
            background: #27864a;
            color: #fff;
        }

        .btn-submit-response:hover {
            background: #1e6d3b;
        }

        .response-dialog {
            position: fixed;
            inset: 0;
            margin: auto;

            width: min(500px, calc(100% - 30px));
            max-width: 500px;
            max-height: calc(100% - 30px);
            overflow-y: auto;

            padding: 0;
            border: none;
            border-radius: 14px;
            background: #fff;
            color: #202938;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        }

        /* Dark mode */
        html.dark-mode .response-dialog,
        body.dark-mode .response-dialog,
        html[data-bs-theme="dark"] .response-dialog,
        body[data-bs-theme="dark"] .response-dialog {
            background: #1f2937;
            color: #e5e7eb;
        }

        html.dark-mode .response-form-group textarea,
        html.dark-mode .response-form-group select,
        body.dark-mode .response-form-group textarea,
        body.dark-mode .response-form-group select {
            background: #111827;
            color: #e5e7eb;
            border-color: #374151;
        }

        .btn-response {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            border: none;
            border-radius: 8px;
            background: #27864a;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: .2s ease;
        }

        .btn-response:hover {
            background: #1e6d3b;
        }

        .detail-page {
            --detail-bg: #f5f7fb;
            --detail-card: #fff;
            --detail-text: #202938;
            --detail-muted: #8490a2;
            --detail-border: #e8edf3;

            padding: 24px;
            background: var(--detail-bg);
            color: var(--detail-text);
            border-radius: 12px;
            min-height: 100%;
        }

        .detail-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .detail-breadcrumb {
            font-size: 12px;
            color: var(--detail-muted);
            margin-bottom: 8px;
        }

        .detail-breadcrumb span {
            margin: 0 6px;
        }

        .detail-header h4 {
            font-size: 23px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .detail-header p {
            color: var(--detail-muted);
            font-size: 13px;
            margin: 0;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid var(--detail-border);
            border-radius: 8px;
            color: var(--detail-text);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            background: var(--detail-card);
        }

        .detail-card {
            background: var(--detail-card);
            border: 1px solid var(--detail-border);
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .detail-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding: 20px 22px;
            border-bottom: 1px solid var(--detail-border);
        }

        .detail-card-header h5 {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .detail-card-header p {
            color: var(--detail-muted);
            font-size: 12px;
            margin: 0;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            padding: 22px;
        }

        .detail-item {
            min-width: 0;
            padding: 13px;
            background: var(--detail-bg);
            border: 1px solid var(--detail-border);
            border-radius: 8px;
        }

        .detail-item label {
            display: block;
            font-size: 11px;
            color: var(--detail-muted);
            margin-bottom: 7px;
            font-weight: 600;
        }

        .detail-item strong {
            display: block;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .detail-item p {
            margin: 0;
            font-size: 13px;
            line-height: 1.7;
        }

        .detail-item.full {
            grid-column: 1 / -1;
        }

        .detail-section-title {
            grid-column: 1 / -1;
            font-size: 12px;
            font-weight: 700;
            color: #27864a;
            padding-bottom: 9px;
            border-bottom: 1px solid var(--detail-border);
        }

        .detail-empty {
            padding: 35px 20px;
            text-align: center;
            color: var(--detail-muted);
            font-size: 13px;
        }

        .photo-count {
            font-size: 12px;
            font-weight: 600;
            color: #27864a;
            background: #e8f5ec;
            padding: 6px 10px;
            border-radius: 20px;
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 16px;
            padding: 22px;
        }

        .photo-item {
            border: 1px solid var(--detail-border);
            border-radius: 10px;
            overflow: hidden;
        }

        .photo-item img {
            width: 100%;
            height: 190px;
            display: block;
            object-fit: cover;
        }

        .photo-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
            padding: 12px;
        }

        .photo-info span {
            font-size: 12px;
            font-weight: 600;
        }

        .photo-info small {
            color: var(--detail-muted);
            font-size: 11px;
        }

        @media (max-width: 768px) {
            .detail-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .detail-page {
                padding: 14px;
            }
        }

        @media (max-width: 480px) {
            .detail-grid {
                grid-template-columns: 1fr;
                padding: 14px;
            }

            .detail-item.full,
            .detail-section-title {
                grid-column: auto;
            }
        }

        html.dark-mode .detail-page,
        body.dark-mode .detail-page,
        html[data-bs-theme="dark"] .detail-page,
        body[data-bs-theme="dark"] .detail-page {
            --detail-bg: #111827;
            --detail-card: #1f2937;
            --detail-text: #e5e7eb;
            --detail-muted: #9ca3af;
            --detail-border: #374151;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dialog = document.getElementById('dialogResponsLaporan');

            const btnBuka = document.getElementById('btnBukaRespons');
            const btnTutup = document.getElementById('btnTutupRespons');
            const btnBatal = document.getElementById('btnBatalRespons');

            btnBuka?.addEventListener('click', function() {
                dialog.showModal();
            });

            btnTutup?.addEventListener('click', function() {
                dialog.close();
            });

            btnBatal?.addEventListener('click', function() {
                dialog.close();
            });

            // Tutup dialog ketika pengguna klik area backdrop.
            dialog?.addEventListener('click', function(event) {
                if (event.target === dialog) {
                    dialog.close();
                }
            });
        });
    </script>
@endsection
