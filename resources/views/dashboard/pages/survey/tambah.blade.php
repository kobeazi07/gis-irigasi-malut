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
            @include('dashboard-static.survey.confirmation', ['idSurvei' => $idSurveiTerkirim])
        @else
            <x-dasher.breadcrumb :items="[
                ['label' => 'Survei', 'href' => route('survey.index')],
                ['label' => 'Tambah survei'],
            ]" />

            <header>
                <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading dasher:md:text-[2rem]/[1.35]">Tambah Survei</h1>
                <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">Catat kondisi, petugas, dan lokasi bangunan irigasi.</p>
            </header>

            <form method="post" action="{{ route('survey.store') }}" enctype="multipart/form-data" class="dasher:grid dasher:gap-5" data-survey-form>
                @csrf
                @if (session('error'))
                    <x-dasher.card>
                        <p role="alert" class="dasher:text-danger-text">{{ session('error') }}</p>
                    </x-dasher.card>
                @endif
                <div class="dasher:grid dasher:gap-4 dasher:xl:grid-cols-2 dasher:xl:gap-5">
                    <x-dasher.card class="survey-form-card">
                        <h2>Identitas bangunan</h2>

                        <fieldset @error('jenis_bangunan') aria-describedby="jenis-bangunan-error" @enderror>
                            <legend>Jenis Bangunan <span class="dasher:text-danger-text" aria-hidden="true">*</span></legend>
                            <div class="survey-choices">
                                @foreach (\App\Enum\JenisBangunan::cases() as $pilihan)
                                    <x-dasher.radio name="jenis_bangunan" :value="$pilihan->value" :checked="($isian['jenis_bangunan'] ?? null) === $pilihan->value" required>{{ $pilihan->label() }}</x-dasher.radio>
                                @endforeach
                            </div>
                            @error('jenis_bangunan')
                                <p id="jenis-bangunan-error" class="dasher:text-dashboard-small dasher:text-danger-text">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <x-dasher.text-input id="tipe-bangunan" name="tipe_bangunan" label="Tipe Bangunan" placeholder="Contoh: Pintu air" maxlength="255" :value="$isian['tipe_bangunan'] ?? null" :error="$errors->first('tipe_bangunan')" required />

                        <fieldset @error('fungsi_bangunan') aria-describedby="fungsi-bangunan-error" @enderror>
                            <legend>Fungsi Bangunan <span class="dasher:text-danger-text" aria-hidden="true">*</span></legend>
                            <div class="survey-choices">
                                @foreach (\App\Enum\FungsiBangunan::cases() as $pilihan)
                                    <x-dasher.radio name="fungsi_bangunan" :value="$pilihan->value" :checked="($isian['fungsi_bangunan'] ?? null) === $pilihan->value" required>{{ $pilihan->label() }}</x-dasher.radio>
                                @endforeach
                            </div>
                            @error('fungsi_bangunan')
                                <p id="fungsi-bangunan-error" class="dasher:text-dashboard-small dasher:text-danger-text">{{ $message }}</p>
                            @enderror
                        </fieldset>
                    </x-dasher.card>

                    <x-dasher.card class="survey-form-card">
                        <h2>Penilaian kondisi</h2>

                        <fieldset @error('kondisi_bangunan') aria-describedby="kondisi-bangunan-error" @enderror>
                            <legend>Kondisi Bangunan <span class="dasher:text-danger-text" aria-hidden="true">*</span></legend>
                            <div class="survey-choices survey-choices-columns">
                                @foreach (\App\Enum\KondisiBangunan::cases() as $pilihan)
                                    <x-dasher.radio name="kondisi_bangunan" :value="$pilihan->value" :checked="($isian['kondisi_bangunan'] ?? null) === $pilihan->value" required>{{ $pilihan->label() }}</x-dasher.radio>
                                @endforeach
                            </div>
                            @error('kondisi_bangunan')
                                <p id="kondisi-bangunan-error" class="dasher:text-dashboard-small dasher:text-danger-text">{{ $message }}</p>
                            @enderror
                        </fieldset>

                        <x-dasher.text-input id="tanggal-survei" type="date" name="tanggal_survei" label="Tanggal Survei" :value="$isian['tanggal_survei'] ?? null" :error="$errors->first('tanggal_survei')" required />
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
                                        @error('tanda_tangan') aria-invalid="true" @enderror
                                        tabindex="0"
                                        data-survey-signature
                                    ></canvas>
                                    <span class="survey-signature-cursor" aria-hidden="true" data-survey-signature-cursor></span>
                                </div>
                                <p id="survey-signature-guide" class="dasher:border-t dasher:border-dashed dasher:border-track dasher:px-3 dasher:py-2 dasher:text-center dasher:text-dashboard-small dasher:text-muted">Tanda tangan di atas garis</p>
                            </div>
                            <p id="survey-signature-help" class="dasher:text-dashboard-small dasher:text-muted">Tanda tangan wajib diisi. Gunakan panah untuk menggeser penanda dan Spasi untuk mulai atau berhenti menggambar dengan keyboard.</p>
                            <p class="dasher:sr-only" role="status" data-survey-signature-status></p>
                            <p id="survey-signature-error" class="dasher:text-dashboard-small dasher:font-semibold dasher:text-danger-text" role="alert" @if (! $errors->has('tanda_tangan')) hidden @endif>{{ $errors->first('tanda_tangan') ?: 'Lengkapi tanda tangan petugas.' }}</p>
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
                            <x-dasher.text-input id="lintang" type="number" name="lintang" label="Lintang" placeholder="0.000000" step="any" min="-90" max="90" :value="$isian['lintang'] ?? null" :error="$errors->first('lintang')" required />
                            <x-dasher.text-input id="bujur" type="number" name="bujur" label="Bujur" placeholder="127.000000" step="any" min="-180" max="180" :value="$isian['bujur'] ?? null" :error="$errors->first('bujur')" required />
                        </div>
                    </x-dasher.card>
                </div>

                <div class="dasher:flex dasher:flex-col dasher:gap-3 dasher:sm:flex-row dasher:sm:items-center dasher:sm:justify-between">
                    <p class="dasher:text-dashboard-label dasher:text-muted">
                        <span class="dasher:text-danger-text">*</span> Wajib diisi
                    </p>
                    <x-dasher.button variant="primary" type="submit" data-survey-submit disabled>Kirim survei</x-dasher.button>
                </div>
            </form>
        @endif
    </div>
@endsection
