@extends('dashboard-static.layout')

@section('title', 'Edit Survei Saluran')

@section('content')

    @php
        $tanggalSurvei = $detail->tanggal_survei ? \Carbon\Carbon::parse($detail->tanggal_survei)->format('Y-m-d') : '';

        $jenisEnumClass = $detail->jenis_bangunan ? get_class($detail->jenis_bangunan) : null;

        $fungsiEnumClass = $detail->fungsi_bangunan ? get_class($detail->fungsi_bangunan) : null;

        $kondisiEnumClass = $detail->kondisi_bangunan ? get_class($detail->kondisi_bangunan) : null;

        $jenisOptions = $jenisEnumClass ? $jenisEnumClass::cases() : [];
        $fungsiOptions = $fungsiEnumClass ? $fungsiEnumClass::cases() : [];
        $kondisiOptions = $kondisiEnumClass ? $kondisiEnumClass::cases() : [];
    @endphp

    <div class="survey-edit-page">

        {{-- HEADER --}}
        <div class="survey-edit-header">
            <div>
                <div class="survey-breadcrumb">
                    Dashboard <span>/</span> Survei <span>/</span> Edit
                </div>

                <h4>Edit Survei Saluran</h4>
                <p>Perbarui informasi hasil survei bangunan irigasi.</p>
            </div>

            <a href="{{ route('survey.index') }}" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
        </div>

        {{-- NOTIFIKASI --}}
        @if (session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM EDIT --}}
        <form action="{{ route('survey.save', $detail->id) }}" method="POST" enctype="multipart/form-data"
            id="surveyEditForm">
            @csrf

            {{-- INFORMASI SURVEI --}}
            <div class="survey-edit-card">

                <div class="survey-card-header">
                    <div>
                        <h5>Informasi Survei</h5>
                        <p>Identitas dan hasil survei bangunan.</p>
                    </div>

                    <span class="survey-id">
                        SURVEI #{{ $detail->id }}
                    </span>
                </div>
                <input type="hidden" value="{{ $detail->id }}" disabled>
                <div class="survey-form-grid">



                    <div class="survey-form-group">
                        <label>Jenis Bangunan <span>*</span></label>

                        <select name="jenis_bangunan" required>
                            <option value="">Pilih jenis bangunan</option>

                            @foreach ($jenisOptions as $option)
                                <option value="{{ $option->value }}" @selected(old('jenis_bangunan', $detail->jenis_bangunan?->value) === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="survey-form-group">
                        <label>Tipe Bangunan</label>

                        <input type="text" name="tipe_bangunan"
                            value="{{ old('tipe_bangunan', $detail->tipe_bangunan) }}" placeholder="Masukkan tipe bangunan">
                    </div>

                    <div class="survey-form-group">
                        <label>Fungsi Bangunan <span>*</span></label>

                        <select name="fungsi_bangunan" required>
                            <option value="">Pilih fungsi bangunan</option>

                            @foreach ($fungsiOptions as $option)
                                <option value="{{ $option->value }}" @selected(old('fungsi_bangunan', $detail->fungsi_bangunan?->value) === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="survey-form-group">
                        <label>Kondisi Bangunan <span>*</span></label>

                        <select name="kondisi_bangunan" required>
                            <option value="">Pilih kondisi bangunan</option>

                            @foreach ($kondisiOptions as $option)
                                <option value="{{ $option->value }}" @selected(old('kondisi_bangunan', $detail->kondisi_bangunan?->value) === $option->value)>
                                    {{ $option->label() }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="survey-form-group">
                        <label>Tanggal Survei <span>*</span></label>

                        <input type="date" name="tanggal_survei" value="{{ old('tanggal_survei', $tanggalSurvei) }}"
                            required>
                    </div>

                </div>
            </div>

            {{-- LOKASI SURVEI --}}
            <div class="survey-edit-card">

                <div class="survey-card-header">
                    <div>
                        <h5>Lokasi Survei</h5>
                        <p>Perbarui koordinat geografis lokasi bangunan.</p>
                    </div>
                </div>

                <div class="survey-form-grid">

                    <div class="survey-form-group">
                        <label>Latitude / Lintang</label>

                        <input type="number" step="any" name="lintang" value="{{ old('lintang', $detail->lintang) }}"
                            placeholder="Contoh: 0.782471">
                    </div>

                    <div class="survey-form-group">
                        <label>Longitude / Bujur</label>

                        <input type="number" step="any" name="bujur" value="{{ old('bujur', $detail->bujur) }}"
                            placeholder="Contoh: 127.378419">
                    </div>

                    @if ($detail->lintang !== null && $detail->bujur !== null)
                        <div class="survey-form-group full">
                            <label>Lokasi Saat Ini</label>

                            <a href="https://www.google.com/maps?q={{ $detail->lintang }},{{ $detail->bujur }}"
                                target="_blank" rel="noopener noreferrer" class="btn-map">
                                <i class="bi bi-geo-alt"></i>
                                Lihat Lokasi di Google Maps
                            </a>
                        </div>
                    @endif

                </div>
            </div>
            <x-dasher.card class="survey-form-card">
                <h2>Dokumentasi</h2>
                <p id="survey-photo-help" class="dasher:text-dashboard-label dasher:text-muted">Unggah satu foto
                    per kolom dalam format JPEG, PNG, atau WebP. Ukuran maksimal 10 MB per foto.</p>
                @foreach (\App\Models\Survei::KATEGORI_FOTO as $field => $label)
                    <x-dasher.text-input :id="str_replace('_', '-', $field)" type="file" :name="$field" :label="$label"
                        accept="image/jpeg,image/png,image/webp" aria-describedby="survey-photo-help" :error="$errors->first($field)"
                        class="dasher:py-2" />
                @endforeach
            </x-dasher.card>


            <div class="survey-edit-card" style="margin-top: 20px;">
                <div class="survey-card-header">
                    <h5>Dokumentasi</h5>
                </div>

                <div class="survey-form-grid">
                    @foreach (\App\Models\Survei::KATEGORI_FOTO as $kategori => $label)
                        <figure class="survey-documentation-photo">
                            <figcaption>{{ $label }}</figcaption>
                            @if ($detail->getAttribute('jalur_berkas_' . $kategori))
                                @php($urlFoto = route('survey.foto', ['survei' => $detail, 'kategori' => $kategori]))
                                <a href="{{ $urlFoto }}">
                                    <img src="{{ $urlFoto }}" alt="{{ $label }}" loading="lazy">
                                </a>
                            @else
                                <small>Belum ada foto.</small>
                            @endif
                        </figure>
                    @endforeach
                </div>
            </div>

            {{-- INFORMASI STATUS --}}
            <div class="survey-edit-card">

                <div class="survey-card-header">
                    <div>
                        <h5>Status Publikasi</h5>
                        <p>Informasi status data survei saat ini.</p>
                    </div>

                    <span class="status-badge {{ ($detail->status ?? 'draft') === 'published' ? 'published' : 'draft' }}">
                        {{ ucfirst($detail->status ?? 'draft') }}
                    </span>
                </div>

                <div class="survey-status-info">
                    <i class="bi bi-info-circle"></i>

                    <span>
                        Save akan menyimpan perubahan sebagai draft.
                        Save and Publish akan menyimpan perubahan sekaligus
                        mengubah status menjadi published.
                    </span>
                </div>

            </div>

            {{-- TOMBOL AKSI --}}

            {{-- TOMBOL AKSI --}}
            <div class="survey-form-actions">

                <a href="{{ route('survey.index') }}" class="btn-cancel">
                    Batal
                </a>

                {{-- SIMPAN LOKAL --}}
                <button type="submit" name="submit_action" value="save" class="btn-save">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-floppy-fill" viewBox="0 0 16 16">
                        <path
                            d="M0 1.5A1.5 1.5 0 0 1 1.5 0H3v5.5A1.5 1.5 0 0 0 4.5 7h7A1.5 1.5 0 0 0 13 5.5V0h.086a1.5 1.5 0 0 1 1.06.44l1.415 1.414A1.5 1.5 0 0 1 16 2.914V14.5a1.5 1.5 0 0 1-1.5 1.5H14v-5.5A1.5 1.5 0 0 0 12.5 9h-9A1.5 1.5 0 0 0 2 10.5V16h-.5A1.5 1.5 0 0 1 0 14.5z" />
                        <path
                            d="M3 16h10v-5.5a.5.5 0 0 0-.5-.5h-9a.5.5 0 0 0-.5.5zm9-16H4v5.5a.5.5 0 0 0 .5.5h7a.5.5 0 0 0 .5-.5zM9 1h2v4H9z" />
                    </svg>
                    Simpan
                </button>

                {{-- SIMPAN DAN PUBLIKASI --}}
                <button type="submit" name="submit_action" value="publish"
                    formaction="{{ route('survey.publish', $detail->id) }}" class="btn-publish">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-file-earmark-arrow-up-fill" viewBox="0 0 16 16">
                        <path
                            d="M9.293 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V4.707A1 1 0 0 0 13.707 4L10 .293A1 1 0 0 0 9.293 0M9.5 3.5v-2l3 3h-2a1 1 0 0 1-1-1M6.354 9.854a.5.5 0 0 1-.708-.708l2-2a.5.5 0 0 1 .708 0l2 2a.5.5 0 0 1-.708.708L8.5 8.707V12.5a.5.5 0 0 1-1 0V8.707z" />
                    </svg>
                    Simpan dan Publikasi
                </button>

            </div>


        </form>

    </div>

    <style>
        .survey-edit-page {
            --edit-bg: #f5f7fb;
            --edit-card: #fff;
            --edit-text: #202938;
            --edit-muted: #8490a2;
            --edit-border: #e5eaf1;

            padding: 24px;
            background: var(--edit-bg);
            color: var(--edit-text);
            border-radius: 12px;
        }

        .survey-edit-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 24px;
        }

        .survey-breadcrumb {
            color: var(--edit-muted);
            font-size: 12px;
            margin-bottom: 8px;
        }

        .survey-breadcrumb span {
            margin: 0 6px;
        }

        .survey-edit-header h4 {
            font-size: 23px;
            font-weight: 700;
            margin: 0 0 6px;
        }

        .survey-edit-header p,
        .survey-card-header p {
            color: var(--edit-muted);
            font-size: 13px;
            margin: 0;
        }

        .btn-back,
        .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 15px;
            border: 1px solid var(--edit-border);
            border-radius: 8px;
            color: var(--edit-text);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            background: var(--edit-card);
        }

        .btn-back:hover,
        .btn-cancel:hover {
            background: var(--edit-bg);
            color: var(--edit-text);
        }

        .survey-edit-card {
            background: var(--edit-card);
            border: 1px solid var(--edit-border);
            border-radius: 12px;
            margin-bottom: 20px;
            overflow: hidden;
        }

        .survey-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 20px 22px;
            border-bottom: 1px solid var(--edit-border);
        }

        .survey-card-header h5 {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .survey-id {
            color: #27864a;
            background: #e8f5ec;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .survey-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            padding: 22px;
        }

        .survey-form-group {
            min-width: 0;
        }

        .survey-form-group label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .survey-form-group label span {
            color: #dc3545;
        }

        .survey-form-group input,
        .survey-form-group select {
            display: block;
            width: 100%;
            min-height: 43px;
            padding: 10px 12px;
            border: 1px solid var(--edit-border);
            border-radius: 8px;
            background: var(--edit-card);
            color: var(--edit-text);
            font-size: 13px;
        }

        .survey-form-group input:focus,
        .survey-form-group select:focus {
            outline: none;
            border-color: #2878e5;
            box-shadow: 0 0 0 3px rgba(40, 120, 229, .1);
        }

        .survey-form-group input:disabled {
            background: var(--edit-bg);
            opacity: .7;
        }

        .survey-form-group small {
            display: block;
            color: var(--edit-muted);
            margin-top: 7px;
            font-size: 11px;
        }

        .survey-form-group.full {
            grid-column: 1 / -1;
        }

        .btn-map {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 9px 13px;
            border-radius: 7px;
            background: #27864a;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .btn-map:hover {
            background: #1e6d3b;
            color: #fff;
        }

        .survey-documentation-photo {
            min-width: 0;
            margin: 0;
        }

        .survey-documentation-photo figcaption {
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .survey-documentation-photo img {
            display: block;
            width: 100%;
            height: 220px;
            object-fit: contain;
            border: 1px solid var(--edit-border);
            border-radius: 10px;
            background: var(--edit-bg);
        }

        .survey-documentation-photo small {
            color: var(--edit-muted);
        }

        .survey-status-info {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 18px 22px;
            color: var(--edit-muted);
            font-size: 13px;
        }

        .survey-status-info i {
            color: #2878e5;
            font-size: 17px;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .status-badge.draft {
            background: #fff3cd;
            color: #856404;
        }

        .status-badge.published {
            background: #d1e7dd;
            color: #0f5132;
        }

        .survey-form-actions {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 0 20px;
        }

        .survey-form-actions button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border: 0;
            border-radius: 8px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s ease;
        }

        .btn-save {
            background: #2878e5;
        }

        .btn-save:hover {
            background: #1d63c2;
        }

        .btn-publish {
            background: #198754;
        }

        .btn-publish:hover {
            background: #146c43;
        }

        @media (max-width: 600px) {
            .survey-edit-page {
                padding: 14px;
            }

            .survey-form-grid {
                grid-template-columns: 1fr;
                padding: 16px;
            }

            .survey-form-group.full {
                grid-column: auto;
            }

            .survey-form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .survey-form-actions>* {
                width: 100%;
                justify-content: center;
            }
        }

        html.dark-mode .survey-edit-page,
        body.dark-mode .survey-edit-page,
        html[data-bs-theme="dark"] .survey-edit-page,
        body[data-bs-theme="dark"] .survey-edit-page {
            --edit-bg: #111827;
            --edit-card: #1f2937;
            --edit-text: #e5e7eb;
            --edit-muted: #9ca3af;
            --edit-border: #374151;
        }
    </style>

@endsection
