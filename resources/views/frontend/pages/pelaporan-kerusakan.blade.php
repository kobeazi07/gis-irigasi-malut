@extends('frontend.layouts.index')

@section('title', session('nomor_pelaporan') ? 'Laporan terkirim' : 'Pelaporan Kerusakan')
@section('description', 'Formulir pelaporan kerusakan saluran dan bangunan irigasi.')

@section('content')
    @vite('resources/js/app.js')

    @php($saluran = old('jenis_kerusakan', 'saluran') === 'saluran')
    @php($nomorPelaporan = session('nomor_pelaporan'))

    <div class="static-form-shell py-8 lg:py-10">
        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-landing-accent hover:underline">
            <span aria-hidden="true" class="text-lg leading-none">←</span> Halaman utama
        </a>
        <h1 class="mt-4 font-landing-display text-landing-heading-mobile font-bold tracking-landing-display lg:text-landing-heading">
            {{ $nomorPelaporan ? 'Laporan terkirim' : 'Pelaporan Kerusakan' }}
        </h1>

        @if ($nomorPelaporan)
            @php($tanggalPelaporan = session('tanggal_pelaporan'))

            <p class="mt-3 max-w-prose text-base text-landing-muted lg:text-lg">Simpan nomor pelaporan untuk memeriksa tindak lanjutnya.</p>

            <section aria-label="Konfirmasi pelaporan" class="static-panel mt-6 grid gap-[1.125rem] p-[1.125rem] md:p-7">
                <span class="grid size-11 place-items-center rounded-lg bg-landing-section text-landing-accent" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m4 12 5 5L20 6" />
                    </svg>
                </span>

                <dl class="grid min-w-0 gap-2 rounded-lg bg-landing-section p-3.5">
                    <dt class="text-sm font-bold text-landing-muted">Nomor pelaporan</dt>
                    <dd class="wrap-anywhere font-landing-display text-[1.5625rem]/[1.1] font-bold tracking-landing-display text-landing-identity md:text-4xl" data-nomor-pelaporan>{{ $nomorPelaporan }}</dd>
                    @if ($tanggalPelaporan)
                        <dd class="text-sm text-landing-muted">
                            Tanggal pelaporan <span aria-hidden="true">·</span>
                            <time datetime="{{ $tanggalPelaporan }}">{{ \Illuminate\Support\Carbon::parse($tanggalPelaporan)->locale('id')->translatedFormat('j F Y') }}</time>
                        </dd>
                    @endif
                </dl>

                <div class="flex flex-col gap-2.5 sm:flex-row sm:gap-3">
                    <a href="{{ route('home.respons-pelaporan', ['nomor_pelaporan' => $nomorPelaporan]) }}" class="static-button static-button-primary justify-between sm:min-w-[14.375rem]">
                        Lihat Status Laporan
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 12h15m-6-6 6 6-6 6" />
                        </svg>
                    </a>
                    <button type="button" hidden class="static-button static-button-outline bg-landing-page sm:min-w-[8.125rem]" data-salin-nomor>Salin Nomor</button>
                </div>
                <p class="text-sm text-landing-muted empty:sr-only" role="status" data-status-salin></p>
            </section>
        @else
            <p class="mt-3 max-w-prose text-landing-copy text-landing-muted">
                Laporkan kerusakan saluran atau bangunan irigasi. Tanda <span class="text-landing-warning-text">*</span> menunjukkan kolom wajib.
            </p>

            @if ($errors->any())
                <div role="alert" class="static-panel mt-4 text-sm">
                    <p class="font-bold">Periksa kembali isian laporan dan pilih kembali foto yang akan dikirim.</p>
                    <ul class="mt-2 list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="post" action="{{ route('home.pelaporan-kerusakan.simpan') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 md:gap-6" data-pelaporan-kerusakan>
                @csrf

                <section aria-labelledby="jenis-kerusakan" class="static-panel">
                    <h2 id="jenis-kerusakan" class="text-sm font-bold">Jenis kerusakan</h2>
                    <fieldset aria-labelledby="jenis-kerusakan" class="mt-2 grid gap-2 sm:flex sm:gap-5">
                        <label class="flex min-h-11 cursor-pointer items-center gap-2 text-sm font-semibold">
                            <input type="radio" name="jenis_kerusakan" value="saluran" @checked($saluran)>
                            Saluran
                        </label>
                        <label class="flex min-h-11 cursor-pointer items-center gap-2 text-sm font-semibold">
                            <input type="radio" name="jenis_kerusakan" value="bangunan_irigasi" @checked(! $saluran)>
                            Bangunan irigasi
                        </label>
                    </fieldset>
                </section>

                <section aria-labelledby="data-pelapor" class="static-panel">
                    <h2 id="data-pelapor" class="font-landing-display text-2xl font-bold tracking-landing-display md:text-[1.75rem]">Data pelapor dan lokasi</h2>
                    <fieldset class="mt-4 grid min-w-0 gap-4 sm:grid-cols-2">
                        @foreach ([
                            ['nama_pelapor', 'Nama pelapor', 'Nama lengkap', 'text', true, 255],
                            ['nomor_telepon', 'Nomor telepon', 'Contoh 08xxxxxxxxxx', 'tel', true, 32],
                            ['lokasi', 'Lokasi', 'Dusun, Kalurahan, Kapanewon', 'text', false, 255],
                            ['nama_daerah_irigasi', 'Nama daerah irigasi (DI)', 'Masukkan nama daerah irigasi', 'text', true, 255],
                        ] as [$name, $label, $placeholder, $type, $isRequired, $maxlength])
                            <label class="static-field">
                                <span>
                                    {{ $label }}
                                    @if ($isRequired)
                                        <span class="text-landing-warning-text">*</span>
                                    @endif
                                </span>
                                <input type="{{ $type }}" name="{{ $name }}" value="{{ old($name) }}" maxlength="{{ $maxlength }}" placeholder="{{ $placeholder }}" class="static-field-control" @required($isRequired)>
                            </label>
                        @endforeach

                        @foreach (['lintang' => ['Lintang', 90], 'bujur' => ['Bujur', 180]] as $name => [$label, $limit])
                            <label class="static-field">
                                <span>{{ $label }} <span class="text-landing-warning-text">*</span></span>
                                <input type="number" name="{{ $name }}" value="{{ old($name) }}" min="{{ -$limit }}"
                                    max="{{ $limit }}" step="any" class="static-field-control" required
                                    @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
                                @error($name)
                                    <span id="{{ $name }}-error" class="text-sm text-landing-warning-text">{{ $message }}</span>
                                @enderror
                            </label>
                        @endforeach
                    </fieldset>

                    <button type="button" class="static-button static-button-outline mt-4" data-form-gps disabled>
                        <span data-form-gps-label>Ambil lokasi GPS</span>
                    </button>
                    <p class="mt-2 text-sm text-landing-warning-text" role="status" data-form-gps-error hidden>
                        Lokasi GPS belum tersedia. Aktifkan izin lokasi dan coba lagi, atau isi lintang dan bujur secara manual.
                    </p>
                    <p class="sr-only" role="status" data-form-gps-status></p>
                </section>

                <section aria-labelledby="foto-keterangan" class="static-panel">
                    <h2 id="foto-keterangan" class="font-landing-display text-2xl font-bold tracking-landing-display md:text-[1.75rem]">Foto dan keterangan</h2>
                    <label for="foto-laporan" class="mt-4 block text-sm font-semibold">Foto kerusakan <span class="text-landing-warning-text">*</span></label>
                    <div class="mt-2 grid justify-items-center gap-3 rounded-xl border border-landing-control-border bg-landing-selected px-4 py-5 text-center">
                        <span aria-hidden="true" class="grid size-10 place-items-center rounded-full bg-landing-section text-2xl leading-none text-landing-accent">+</span>
                        <p id="panduan-foto" class="text-sm font-semibold">Unggah 1–5 foto lanskap (lebih lebar daripada tinggi), dalam format JPEG atau TIFF, maksimal 10 MB per foto.</p>
                        <div class="flex w-full min-w-0 flex-wrap items-center justify-center gap-3">
                            <input id="foto-laporan" name="foto[]" type="file" accept="image/jpeg,image/tiff" multiple required aria-describedby="panduan-foto status-foto" class="static-field-control min-w-0 max-w-full overflow-hidden sm:w-auto" data-foto-galeri>
                            <input type="file" accept="image/jpeg" capture="environment" hidden data-foto-kamera>
                            <button type="button" hidden class="static-button static-button-outline" aria-describedby="panduan-foto" data-ambil-foto>Ambil Foto</button>
                        </div>
                        <p id="status-foto" class="text-sm text-landing-warning-text empty:hidden" role="status" data-status-foto></p>
                        <ul class="grid w-full min-w-0 max-w-md gap-2 text-left text-sm empty:hidden" aria-label="Foto yang dipilih" data-daftar-foto></ul>
                    </div>
                    <label class="static-field mt-4">
                        <span>Keterangan <span class="text-landing-warning-text">*</span></span>
                        <textarea name="keterangan" required rows="4" placeholder="Kelas saluran, posisi bangunan, dan informasi yang diperlukan." class="static-field-control resize-none">{{ old('keterangan') }}</textarea>
                    </label>
                </section>

                <section aria-labelledby="detail-saluran" class="static-panel" data-detail-saluran>
                    <h2 id="detail-saluran" class="font-landing-display text-2xl font-bold tracking-landing-display md:text-[1.75rem]">Detail saluran</h2>
                    <p class="mt-2 text-sm text-landing-muted">Isi dimensi bagian yang rusak dalam sentimeter. Masukkan 0 untuk bagian tanpa kerusakan.</p>

                    <div class="mt-4 grid gap-5 md:grid-cols-[minmax(0,4fr)_minmax(0,5fr)]">
                        <figure class="min-w-0">
                            <img
                                src="{{ asset('assets/landing/diagram-penampang.webp') }}"
                                alt="Diagram dimensi penampang saluran irigasi dengan dinding kiri, dinding kanan, dan lantai saluran"
                                width="388"
                                height="264"
                                loading="lazy"
                                class="h-auto w-full"
                            >
                            <figcaption class="mt-2 text-center text-sm leading-relaxed text-landing-muted">
                                Gunakan diagram untuk mengenali bagian yang diukur.
                            </figcaption>
                        </figure>
                        <fieldset class="grid min-w-0 gap-4 self-start">
                            <label class="static-field">
                                Tipe pasangan saluran
                                <input type="text" name="detail_saluran[tipe_pasangan_saluran]" value="{{ old('detail_saluran.tipe_pasangan_saluran') }}" maxlength="255" placeholder="Masukkan tipe pasangan" class="static-field-control">
                            </label>
                            <label class="static-field">
                                <span>Panjang kerusakan (m) <span class="text-landing-warning-text">*</span></span>
                                <input type="number" name="detail_saluran[panjang_kerusakan_meter]" value="{{ old('detail_saluran.panjang_kerusakan_meter') }}" min="0" max="99999999.99" step="0.01" placeholder="0" class="static-field-control" data-panjang-kerusakan>
                            </label>
                        </fieldset>
                    </div>

                    @foreach ([
                        'Dinding kiri' => ['a1', 'b1', 'c1', 'd1', 'e1'],
                        'Dinding kanan' => ['a2', 'b2', 'c2', 'd2', 'e2'],
                        'Lantai saluran' => ['ld', 'td'],
                    ] as $group => $measurements)
                        <fieldset class="mt-5 min-w-0">
                            <legend class="mb-2 text-sm font-bold">{{ $group }}</legend>
                            <div class="grid grid-cols-3 gap-2.5 md:grid-cols-5">
                                @foreach ($measurements as $measurement)
                                    <label class="static-field">
                                        {{ $measurement }} (cm)
                                        <input type="number" name="detail_saluran[{{ $measurement }}_cm]" value="{{ old('detail_saluran.'.$measurement.'_cm') }}" min="0" max="99999999.99" step="0.01" placeholder="0" class="static-field-control">
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </section>

                <div class="flex justify-end">
                    <button type="submit" class="static-button static-button-primary w-full sm:w-auto">
                        Kirim Laporan <span aria-hidden="true" class="text-lg leading-none">→</span>
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection
