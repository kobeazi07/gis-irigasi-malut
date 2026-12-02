@extends('home-static.layout')

@section('title', 'Pelaporan Kerusakan')
@section('description', 'Pratinjau formulir pelaporan kerusakan saluran dan bangunan irigasi.')

@section('content')
    <div class="static-form-shell py-8 lg:py-10">
        <a href="{{ route('landing.home-static') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-landing-accent hover:underline">
            <span aria-hidden="true" class="text-lg leading-none">←</span> Halaman utama
        </a>
        <h1 class="mt-4 font-landing-display text-landing-heading-mobile font-bold tracking-landing-display lg:text-landing-heading">
            Pelaporan Kerusakan
        </h1>
        <p class="mt-3 max-w-prose text-landing-copy text-landing-muted">
            Laporkan kerusakan saluran atau bangunan irigasi. Tanda * menunjukkan kolom wajib.
        </p>
        <p class="mt-2 text-sm font-semibold text-landing-accent">Pratinjau formulir. Pengiriman dan unggah foto belum tersedia.</p>

        <div class="mt-6 grid gap-5 md:gap-6">
            <section aria-labelledby="jenis-kerusakan" class="static-panel">
                <h2 id="jenis-kerusakan" class="text-sm font-bold">Jenis kerusakan</h2>
                <div class="mt-2 grid grid-cols-2 gap-2 sm:flex">
                    <span class="static-button static-button-primary px-3 text-center sm:min-w-40 sm:px-5">Saluran</span>
                    <button type="button" disabled class="static-button static-button-outline px-3 text-center sm:min-w-40 sm:px-5">Bangunan irigasi</button>
                </div>
            </section>

            <section aria-labelledby="data-pelapor" class="static-panel">
                <h2 id="data-pelapor" class="font-landing-display text-2xl font-bold tracking-landing-display md:text-[1.75rem]">Data pelapor dan lokasi</h2>
                <fieldset disabled class="mt-4 grid min-w-0 gap-4 sm:grid-cols-2">
                    @foreach ([
                        ['Nama pelapor *', 'Nama lengkap', 'text'],
                        ['Nomor telepon *', 'Contoh 08xxxxxxxxxx', 'tel'],
                        ['Lokasi', 'Dusun, Kalurahan, Kapanewon', 'text'],
                        ['Nama daerah irigasi (DI) *', 'Masukkan nama daerah irigasi', 'text'],
                    ] as [$label, $placeholder, $type])
                        <label class="static-field">
                            {{ $label }}
                            <input type="{{ $type }}" placeholder="{{ $placeholder }}" class="static-field-control">
                        </label>
                    @endforeach
                </fieldset>
            </section>

            <section aria-labelledby="foto-keterangan" class="static-panel">
                <h2 id="foto-keterangan" class="font-landing-display text-2xl font-bold tracking-landing-display md:text-[1.75rem]">Foto dan keterangan</h2>
                <p class="mt-4 text-sm font-semibold">Foto kerusakan *</p>
                <div class="mt-2 grid justify-items-center gap-3 rounded-xl border border-landing-control-border bg-landing-selected px-4 py-5 text-center">
                    <span aria-hidden="true" class="grid size-10 place-items-center rounded-full bg-landing-section text-2xl leading-none text-landing-accent">+</span>
                    <p class="text-sm font-semibold">Ambil foto dengan fitur Lokasi aktif dan posisi lanskap.</p>
                    <p class="text-sm text-landing-muted">Maksimal 5 gambar atau sketsa, masing-masing 10 MB.</p>
                    <button type="button" disabled class="static-button static-button-outline">Pilih Foto</button>
                </div>
                <label class="static-field mt-4">
                    Keterangan *
                    <textarea disabled rows="4" placeholder="Kelas saluran, posisi bangunan, dan informasi yang diperlukan." class="static-field-control resize-none"></textarea>
                </label>
            </section>

            <section aria-labelledby="detail-saluran" class="static-panel">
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
                    <fieldset disabled class="grid min-w-0 gap-4 self-start">
                        <label class="static-field">
                            Tipe pasangan saluran
                            <input type="text" placeholder="Masukkan tipe pasangan" class="static-field-control">
                        </label>
                        <label class="static-field">
                            Panjang kerusakan (m) *
                            <input type="number" min="0" placeholder="0" class="static-field-control">
                        </label>
                    </fieldset>
                </div>

                @foreach ([
                    'Dinding kiri' => ['a1', 'b1', 'c1', 'd1', 'e1'],
                    'Dinding kanan' => ['a2', 'b2', 'c2', 'd2', 'e2'],
                    'Lantai saluran' => ['ld', 'td'],
                ] as $group => $measurements)
                    <fieldset disabled class="mt-5 min-w-0">
                        <legend class="mb-2 text-sm font-bold">{{ $group }}</legend>
                        <div class="grid grid-cols-3 gap-2.5 md:grid-cols-5">
                            @foreach ($measurements as $measurement)
                                <label class="static-field">
                                    {{ $measurement }} (cm)
                                    <input type="number" min="0" placeholder="0" class="static-field-control">
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endforeach
            </section>

            <div class="flex justify-end">
                <button type="button" disabled class="static-button static-button-primary w-full sm:w-auto">
                    Kirim Laporan <span aria-hidden="true" class="text-lg leading-none">→</span>
                </button>
            </div>
        </div>
    </div>
@endsection
