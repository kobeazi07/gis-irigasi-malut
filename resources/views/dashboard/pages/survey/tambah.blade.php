@extends('dashboard-static.layout')

@php
    $isSurveyPreview = $isSurveyPreview ?? false;
@endphp

@section('title', 'Tambah Survei')

@push('page-assets')
    @vite(['resources/css/dashboard-survey-static.css', 'resources/js/dashboard-survey-static.js'])
@endpush

@section('content')
    <div class="dasher:grid dasher:gap-5" data-survey-create>
        <x-dasher.breadcrumb :items="[
            ['label' => 'Survei', 'href' => route('HalamanISurvey')],
            ['label' => 'Tambah survei'],
        ]" data-survey-form-breadcrumb />

        <header data-survey-form-header>
            <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading dasher:md:text-[2rem]/[1.35]">Tambah Survei</h1>
            <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">Catat kondisi, petugas, dan lokasi bangunan irigasi.</p>
        </header>

        @if ($isSurveyPreview)
            <form method="post" class="dasher:grid dasher:gap-5" data-survey-form>
        @else
            <div class="dasher:grid dasher:gap-5" data-survey-form>
        @endif
            <div class="dasher:grid dasher:gap-4 dasher:xl:grid-cols-2 dasher:xl:gap-5">
                <x-dasher.card class="survey-form-card">
                    <h2>Identitas bangunan</h2>

                    <fieldset>
                        <legend>Jenis Bangunan <span class="dasher:text-danger-text" aria-hidden="true">*</span></legend>
                        <div class="survey-choices">
                            @foreach (['Bangunan Utama', 'Bangunan Irigasi'] as $choice)
                                <x-dasher.radio name="jenis_bangunan" :value="$choice" required>{{ $choice }}</x-dasher.radio>
                            @endforeach
                        </div>
                    </fieldset>

                    <x-dasher.text-input id="tipe-bangunan" name="tipe_bangunan" label="Tipe Bangunan" placeholder="Contoh: Pintu air" maxlength="255" required />

                    <fieldset>
                        <legend>Fungsi Bangunan <span class="dasher:text-danger-text" aria-hidden="true">*</span></legend>
                        <div class="survey-choices">
                            @foreach (['Berfungsi', 'Tidak Berfungsi'] as $choice)
                                <x-dasher.radio name="fungsi_bangunan" :value="$choice" required>{{ $choice }}</x-dasher.radio>
                            @endforeach
                        </div>
                    </fieldset>
                </x-dasher.card>

                <x-dasher.card class="survey-form-card">
                    <h2>Penilaian kondisi</h2>

                    <fieldset>
                        <legend>Kondisi Bangunan <span class="dasher:text-danger-text" aria-hidden="true">*</span></legend>
                        <div class="survey-choices survey-choices-columns">
                            @foreach (['Baik', 'Rusak', 'Rusak Ringan', 'Rusak Sedang', 'Rusak Berat', 'Tidak Dinilai'] as $choice)
                                <x-dasher.radio name="kondisi_bangunan" :value="$choice" required>{{ $choice }}</x-dasher.radio>
                            @endforeach
                        </div>
                    </fieldset>

                    <x-dasher.text-input id="tanggal-survei" type="date" name="tanggal_survei" label="Tanggal Survei" required />
                </x-dasher.card>

                <x-dasher.card class="survey-form-card">
                    <h2>Tanda tangan petugas</h2>
                    <div class="dasher:grid dasher:gap-2">
                        <div class="dasher:flex dasher:items-center dasher:justify-between dasher:gap-2">
                            <p id="survey-signature-label" class="dasher:text-dashboard-label dasher:font-semibold">
                                Petugas Survei <span class="dasher:text-danger-text" aria-hidden="true">*</span>
                            </p>
                            <x-dasher.button variant="outline" size="small" data-survey-signature-clear disabled>Hapus</x-dasher.button>
                        </div>
                        <div class="dasher:overflow-hidden dasher:rounded-control dasher:border dasher:border-track dasher:bg-panel">
                            <div class="survey-signature-area dasher:relative">
                                <canvas
                                    width="600"
                                    height="176"
                                    class="dasher:block dasher:h-44 dasher:w-full dasher:touch-none dasher:cursor-crosshair"
                                    aria-labelledby="survey-signature-label"
                                    aria-describedby="survey-signature-guide survey-signature-help survey-signature-error"
                                    tabindex="0"
                                    data-survey-signature
                                ></canvas>
                                <span class="survey-signature-cursor" aria-hidden="true" data-survey-signature-cursor></span>
                            </div>
                            <p id="survey-signature-guide" class="dasher:border-t dasher:border-dashed dasher:border-track dasher:px-3 dasher:py-2 dasher:text-center dasher:text-dashboard-small dasher:text-muted">Tanda tangan di atas garis</p>
                        </div>
                        <p id="survey-signature-help" class="dasher:text-dashboard-small dasher:text-muted">Tanda tangan wajib diisi. Gunakan panah untuk menggeser penanda dan Spasi untuk mulai atau berhenti menggambar dengan keyboard.</p>
                        <p class="dasher:sr-only" role="status" data-survey-signature-status></p>
                        <p id="survey-signature-error" class="dasher:text-dashboard-small dasher:font-semibold dasher:text-danger-text" role="alert" hidden>Lengkapi tanda tangan petugas.</p>
                    </div>
                </x-dasher.card>

                <x-dasher.card class="survey-form-card">
                    <h2>Lokasi bangunan</h2>
                    <p class="dasher:text-dashboard-label dasher:text-muted">Gunakan GPS di lapangan atau masukkan koordinat secara manual.</p>

                    <x-dasher.button variant="outline" class="dasher:w-full dasher:sm:w-fit" data-survey-gps disabled>
                        <svg aria-hidden="true" class="dasher:size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 0 1 16 0Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                        <span data-survey-gps-label>Ambil lokasi GPS</span>
                    </x-dasher.button>

                    <div data-survey-gps-error class="dasher:rounded-control dasher:bg-warning-subtle dasher:px-3 dasher:py-2 dasher:text-dashboard-small dasher:text-warning-text" role="status" hidden>
                        <p class="dasher:font-bold">Lokasi GPS belum tersedia</p>
                        <p>Aktifkan izin lokasi dan coba lagi, atau masukkan koordinat secara manual.</p>
                    </div>
                    <p data-survey-gps-status class="dasher:sr-only" role="status"></p>

                    <div class="dasher:grid dasher:gap-3 dasher:sm:grid-cols-2">
                        <x-dasher.text-input id="latitude" type="number" name="latitude" label="Latitude" placeholder="0.000000" step="any" min="-90" max="90" required />
                        <x-dasher.text-input id="longitude" type="number" name="longitude" label="Longitude" placeholder="127.000000" step="any" min="-180" max="180" required />
                    </div>
                </x-dasher.card>
            </div>

            <div class="dasher:flex dasher:flex-col dasher:gap-3 dasher:sm:flex-row dasher:sm:items-center dasher:sm:justify-between">
                <p class="dasher:text-dashboard-label dasher:text-muted">
                    @if ($isSurveyPreview)
                        <span class="dasher:text-danger-text">*</span> Wajib diisi
                    @else
                        Penyimpanan survei belum tersedia.
                    @endif
                </p>
                <x-dasher.button variant="primary" :type="$isSurveyPreview ? 'submit' : 'button'" data-survey-submit disabled>Kirim survei</x-dasher.button>
            </div>
        @if ($isSurveyPreview)
            </form>
            @include('dashboard-static.survey.confirmation')
        @else
            </div>
        @endif
    </div>
@endsection
