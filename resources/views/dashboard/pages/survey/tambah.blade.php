@extends('dashboard-static.layout')

@php
    $idSurveiTerkirim = session('survei_terkirim');
    $isian = array_filter(session()->getOldInput(), 'is_string');
@endphp

@section('title', $idSurveiTerkirim ? 'Survei terkirim' : 'Tambah Survei')

@push('page-assets')
    @vite(['resources/css/dashboard-survey-static.css', 'resources/js/dashboard-survey-static.js'])
@endpush

@section('content')
    <div class="dasher:grid dasher:gap-5" data-survey-create>
        @if ($idSurveiTerkirim)
            @include('dashboard-static.survey.confirmation', [
                'idSurvei' => $idSurveiTerkirim,
            ])
        @else
            <x-dasher.breadcrumb :items="[['label' => 'Survei', 'href' => route('survey.index')], ['label' => 'Tambah survei']]" />

            <header>
                <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading dasher:md:text-[2rem]/[1.35]">
                    Tambah Survei
                </h1>
                <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">
                    Catat kondisi, petugas, dan lokasi bangunan irigasi.
                </p>
            </header>

            <form method="post" action="{{ route('survey.store') }}" enctype="multipart/form-data"
                class="dasher:grid dasher:gap-5" data-survey-form data-survey-user="{{ auth()->id() }}"
                data-survey-index-url="{{ route('survey.index') }}">
                @csrf

                <input type="hidden" name="client_uuid"
                    value="{{ old('client_uuid', (string) \Illuminate\Support\Str::uuid()) }}" data-survey-client-uuid>

                <div class="dasher:rounded-control dasher:bg-panel dasher:px-3 dasher:py-2 dasher:text-dashboard-small dasher:text-muted"
                    data-survey-sync-status role="status" aria-live="polite">
                    Draft belum disimpan.
                </div>

                @if (session('error'))
                    <x-dasher.card>
                        <p role="alert" class="dasher:text-danger-text">
                            {{ session('error') }}
                        </p>
                    </x-dasher.card>
                @endif

                <div class="dasher:grid dasher:gap-4 dasher:xl:grid-cols-2 dasher:xl:gap-5">

                    {{-- IDENTITAS BANGUNAN --}}
                    <x-dasher.card class="survey-form-card">
                        <h2>Identitas bangunan</h2>

                        <fieldset @error('jenis_bangunan') aria-describedby="jenis-bangunan-error" @enderror>
                            <legend>
                                Jenis Bangunan
                                <span class="dasher:text-danger-text" aria-hidden="true">*</span>
                            </legend>

                            <div class="survey-choices">
                                @foreach (\App\Enum\JenisBangunan::cases() as $pilihan)
                                    <x-dasher.radio name="jenis_bangunan" :value="$pilihan->value" :checked="($isian['jenis_bangunan'] ?? null) === $pilihan->value" required>
                                        {{ $pilihan->label() }}
                                    </x-dasher.radio>
                                @endforeach
                            </div>

                            @error('jenis_bangunan')
                                <p id="jenis-bangunan-error" class="dasher:text-dashboard-small dasher:text-danger-text">
                                    {{ $message }}
                                </p>
                            @enderror
                        </fieldset>

                        <x-dasher.text-input id="tipe-bangunan" name="tipe_bangunan" label="Tipe Bangunan"
                            placeholder="Contoh: Pintu air" maxlength="255" :value="$isian['tipe_bangunan'] ?? null" :error="$errors->first('tipe_bangunan')" required />

                        <fieldset @error('fungsi_bangunan') aria-describedby="fungsi-bangunan-error" @enderror>
                            <legend>
                                Fungsi Bangunan
                                <span class="dasher:text-danger-text" aria-hidden="true">*</span>
                            </legend>

                            <div class="survey-choices">
                                @foreach (\App\Enum\FungsiBangunan::cases() as $pilihan)
                                    <x-dasher.radio name="fungsi_bangunan" :value="$pilihan->value" :checked="($isian['fungsi_bangunan'] ?? null) === $pilihan->value" required>
                                        {{ $pilihan->label() }}
                                    </x-dasher.radio>
                                @endforeach
                            </div>

                            @error('fungsi_bangunan')
                                <p id="fungsi-bangunan-error" class="dasher:text-dashboard-small dasher:text-danger-text">
                                    {{ $message }}
                                </p>
                            @enderror
                        </fieldset>
                    </x-dasher.card>

                    {{-- PENILAIAN KONDISI --}}
                    <x-dasher.card class="survey-form-card">
                        <h2>Penilaian kondisi</h2>

                        <fieldset @error('kondisi_bangunan') aria-describedby="kondisi-bangunan-error" @enderror>
                            <legend>
                                Kondisi Bangunan
                                <span class="dasher:text-danger-text" aria-hidden="true">*</span>
                            </legend>

                            <div class="survey-choices survey-choices-columns">
                                @foreach (\App\Enum\KondisiBangunan::cases() as $pilihan)
                                    <x-dasher.radio name="kondisi_bangunan" :value="$pilihan->value" :checked="($isian['kondisi_bangunan'] ?? null) === $pilihan->value" required>
                                        {{ $pilihan->label() }}
                                    </x-dasher.radio>
                                @endforeach
                            </div>

                            @error('kondisi_bangunan')
                                <p id="kondisi-bangunan-error" class="dasher:text-dashboard-small dasher:text-danger-text">
                                    {{ $message }}
                                </p>
                            @enderror
                        </fieldset>

                        <x-dasher.text-input id="tanggal-survei" type="date" name="tanggal_survei" label="Tanggal Survei"
                            :value="$isian['tanggal_survei'] ?? null" :error="$errors->first('tanggal_survei')" required />
                    </x-dasher.card>

                    {{-- DOKUMENTASI --}}
                    <x-dasher.card class="survey-form-card">
                        <h2>Dokumentasi</h2>

                        <p id="survey-photo-help" class="dasher:text-dashboard-label dasher:text-muted">
                            Unggah satu foto per kolom dalam format JPEG,
                            PNG, atau WebP. Ukuran maksimal 10 MB per foto.
                        </p>

                        @foreach (\App\Models\Survei::KATEGORI_FOTO as $field => $label)
                            <x-dasher.text-input :id="str_replace('_', '-', $field)" type="file" :name="$field" :label="$label"
                                accept="image/jpeg,image/png,image/webp" aria-describedby="survey-photo-help"
                                :error="$errors->first($field)" class="dasher:py-2" required />
                        @endforeach
                    </x-dasher.card>

                    {{-- LOKASI BANGUNAN --}}
                    <x-dasher.card class="survey-form-card">
                        <h2>Lokasi bangunan</h2>

                        <p class="dasher:text-dashboard-label dasher:text-muted">
                            Gunakan GPS di lapangan atau masukkan koordinat secara manual.
                        </p>

                        <x-dasher.button variant="outline" class="dasher:w-full dasher:sm:w-fit" data-survey-gps disabled>
                            <svg aria-hidden="true" class="dasher:size-4" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>

                            <span data-survey-gps-label>
                                Ambil lokasi GPS
                            </span>
                        </x-dasher.button>

                        <div data-survey-gps-error
                            class="dasher:rounded-control dasher:bg-warning-subtle dasher:px-3 dasher:py-2 dasher:text-dashboard-small dasher:text-warning-text"
                            role="status" hidden>
                            <p class="dasher:font-bold">
                                Lokasi GPS belum tersedia
                            </p>
                            <p>
                                Aktifkan izin lokasi dan coba lagi,
                                atau masukkan koordinat secara manual.
                            </p>
                        </div>

                        <p data-survey-gps-status class="dasher:sr-only" role="status"></p>

                        <div class="dasher:grid dasher:gap-3 dasher:sm:grid-cols-2">
                            <x-dasher.text-input id="lintang" type="number" name="lintang" label="Lintang"
                                placeholder="0.000000" step="any" min="-90" max="90" :value="$isian['lintang'] ?? null"
                                :error="$errors->first('lintang')" required />

                            <x-dasher.text-input id="bujur" type="number" name="bujur" label="Bujur"
                                placeholder="127.000000" step="any" min="-180" max="180" :value="$isian['bujur'] ?? null"
                                :error="$errors->first('bujur')" required />
                        </div>
                    </x-dasher.card>
                </div>

                {{-- TOMBOL SUBMIT --}}
                <div
                    class="dasher:flex dasher:flex-col dasher:gap-3 dasher:sm:flex-row dasher:sm:items-center dasher:sm:justify-between">
                    <p class="dasher:text-dashboard-label dasher:text-muted">
                        <span class="dasher:text-danger-text">*</span>
                        Wajib diisi
                    </p>

                    <x-dasher.button variant="primary" type="submit" data-survey-submit disabled>
                        Kirim survei
                    </x-dasher.button>
                </div>
            </form>

            {{-- POPUP BERHASIL DISIMPAN OFFLINE --}}


            {{-- <dialog data-survey-offline-popup aria-labelledby="survey-offline-title"
                aria-describedby="survey-offline-description"
                style="
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        right: auto !important;
        bottom: auto !important;
        transform: translate(-50%, -50%) !important;
        margin: 0 !important;
        width: calc(100% - 2rem);
        max-width: 28rem;
        max-height: calc(100% - 2rem);
    "
                class="dasher:rounded-2xl dasher:border-0 dasher:bg-transparent dasher:p-0 dasher:shadow-2xl">
                <div class="dasher:grid dasher:gap-4 dasher:rounded-2xl dasher:bg-panel dasher:p-6 dasher:text-center">

                    <div
                        class="dasher:mx-auto dasher:flex dasher:size-14 dasher:items-center dasher:justify-center dasher:rounded-full dasher:bg-warning-subtle dasher:text-warning-text">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-7">
                            <path d="M12 8v4" />
                            <path d="M12 16h.01" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                    </div>

                    <div class="dasher:grid dasher:gap-2">
                        <h2 id="survey-offline-title" class="dasher:text-lg dasher:font-bold dasher:text-heading">
                            Survei tersimpan offline
                        </h2>

                        <p id="survey-offline-description" class="dasher:text-dashboard-label dasher:text-muted">
                            Survei dan foto berhasil disimpan offline.
                            Menunggu sinkronisasi ketika internet tersedia.
                        </p>
                    </div>

                    <button type="button" data-survey-offline-popup-close
                        class="dasher:w-full dasher:rounded-control dasher:bg-primary dasher:px-4 dasher:py-3 dasher:font-semibold dasher:text-white">
                        Mengerti
                    </button>

                </div>
            </dialog> --}}
            <dialog data-survey-offline-popup aria-labelledby="survey-offline-title"
                aria-describedby="survey-offline-description"
                class="fixed inset-0 m-auto backdrop:bg-black/60 rounded-2xl border-0 bg-transparent p-0 shadow-2xl w-[calc(100%-2rem)] max-w-md"
                style="
        position: fixed !important;
        top: 50% !important;
        left: 50% !important;
        right: auto !important;
        bottom: auto !important;
        transform: translate(-50%, -50%) !important;
        margin: 0 !important;
        width: calc(100% - 2rem);
        max-width: 28rem;
        max-height: calc(100% - 2rem);
    ">
                <div class="dasher:grid dasher:gap-4 dasher:rounded-2xl dasher:bg-panel dasher:p-6 dasher:text-center">

                    <div
                        class="dasher:mx-auto dasher:flex dasher:size-14 dasher:items-center dasher:justify-center dasher:rounded-full dasher:bg-warning-subtle dasher:text-warning-text">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-7">
                            <path d="M12 8v4" />
                            <path d="M12 16h.01" />
                            <circle cx="12" cy="12" r="10" />
                        </svg>
                    </div>

                    <div class="dasher:grid dasher:gap-2">
                        <h2 id="survey-offline-title" class="dasher:text-lg dasher:font-bold dasher:text-heading">
                            Survei tersimpan offline
                        </h2>

                        <p id="survey-offline-description" class="dasher:text-dashboard-label dasher:text-muted">
                            Survei dan foto berhasil disimpan offline.
                            Menunggu sinkronisasi ketika internet tersedia.
                        </p>
                    </div>
                    {{-- 
                    <button type="button" data-survey-offline-popup-close
                        class="dasher:w-full dasher:rounded-control dasher:bg-primary dasher:px-4 dasher:py-3 dasher:font-semibold dasher:text-white">
                        Mengerti
                    </button> --}}
                    <button type="button" data-survey-offline-popup-close
                        class="dasher:w-full dasher:rounded-control dasher:bg-primary dasher:px-4 dasher:py-3 dasher:font-semibold dasher:text-white">
                        Mengerti
                    </button>
                </div>
            </dialog>

        @endif
    </div>
@endsection
