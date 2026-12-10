@extends('frontend.layouts.index')

@section('title', $laporan ? 'Progres Laporan Kerusakan' : 'Respons Pelaporan')
@section('description', 'Lihat status dan tindak lanjut pelaporan irigasi.')

@section('content')
    <div class="static-form-shell pt-5 pb-10 lg:pt-7 lg:pb-14">
        <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-landing-accent hover:underline">
            <span aria-hidden="true" class="text-lg leading-none">←</span> Halaman utama
        </a>
        <h1 class="mt-2 font-landing-display text-[2.25rem]/[1.1] font-bold tracking-landing-display lg:mt-3 lg:text-landing-heading">
            {{ $laporan ? 'Progres Laporan Kerusakan' : 'Respons Pelaporan' }}
        </h1>
        <p class="mt-3 max-w-prose text-base/6 text-landing-muted lg:mt-4 lg:text-lg/7">Masukkan nomor pelaporan untuk melihat status dan tindak lanjut.</p>

        <form method="get" action="{{ route('home.respons-pelaporan') }}" class="static-panel mt-5 grid items-end gap-3 p-[1.125rem] md:grid-cols-[minmax(0,1fr)_auto] md:p-7 lg:mt-6">
            <label class="static-field">
                Nomor pelaporan
                <input id="nomor-pelaporan" type="text" name="nomor_pelaporan" value="{{ $nomorPelaporan }}" maxlength="40" required placeholder="Masukkan nomor pelaporan" class="static-field-control">
            </label>
            <button type="submit" class="static-button static-button-primary justify-between md:min-w-40">
                Cek Status
                <svg aria-hidden="true" viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M4 12h15m-6-6 6 6-6 6" />
                </svg>
            </button>
            @if (! $laporan && $nomorPelaporan !== '')
                <div class="grid gap-1 rounded-lg bg-landing-warning-surface p-3.5 text-sm text-landing-warning-text md:col-span-2" role="status">
                    <p class="font-bold">Nomor pelaporan tidak ditemukan</p>
                    <p>Periksa nomor pada konfirmasi pelaporan, lalu coba lagi.</p>
                </div>
            @endif
        </form>

        @if ($laporan)
            @php
                $tanggal = $laporan->dibuat_pada?->timezone('Asia/Jayapura')->locale('id');
                $tahapAktif = match ($laporan->status) {
                    \App\Enum\StatusLaporanKerusakan::Diterima => 1,
                    \App\Enum\StatusLaporanKerusakan::Diproses => 2,
                    \App\Enum\StatusLaporanKerusakan::Selesai => 3,
                };
                $tahapan = [
                    1 => ['Laporan Diterima', $tanggal?->translatedFormat('j F Y')],
                    2 => ['Laporan Diproses', match ($tahapAktif) {
                        1 => 'Menunggu peninjauan',
                        2 => 'Sedang ditinjau',
                        3 => 'Selesai ditinjau',
                    }],
                    3 => ['Umpan Balik Laporan', filled($laporan->tindak_lanjut) ? 'Tersedia' : 'Belum tersedia'],
                ];
                $parameterLaporan = ['nomor_pelaporan' => $nomorPelaporan];
            @endphp

            <section aria-labelledby="judul-progres" class="static-panel mt-5 p-[1.125rem] md:mt-[1.625rem] md:p-7">
                <h2 id="judul-progres" class="font-landing-display text-2xl/[1.1] font-bold tracking-landing-display md:text-[1.8125rem]/[1.1]">Progres laporan</h2>
                <p class="mt-1 text-sm text-landing-muted">
                    {{ $nomorPelaporan }}
                    @if ($tanggal)
                        <span aria-hidden="true">·</span>
                        <time datetime="{{ $tanggal->toDateString() }}">{{ $tanggal->translatedFormat('j F Y') }}</time>
                    @endif
                </p>

                <ol class="mt-5 grid gap-8 md:grid-cols-3 md:gap-0">
                    @foreach ($tahapan as $nomorTahap => [$judulTahap, $keteranganTahap])
                        <li class="static-status-step relative grid grid-cols-[auto_minmax(0,1fr)] items-start gap-x-3.5 md:grid-cols-1 md:justify-items-center md:gap-y-2 md:text-center" data-tahap="{{ $nomorTahap }}" @if ($nomorTahap === $tahapAktif) aria-current="step" @endif>
                            <span aria-hidden="true" @class([
                                'relative z-10 grid size-[2.0625rem] place-items-center rounded-full border text-sm font-bold',
                                'border-landing-primary bg-landing-primary text-landing-on-primary' => $nomorTahap === 1 || $nomorTahap < $tahapAktif,
                                'border-landing-accent bg-landing-section text-landing-accent' => $nomorTahap !== 1 && $nomorTahap === $tahapAktif,
                                'border-landing-input-border bg-landing-page text-landing-muted' => $nomorTahap > $tahapAktif,
                            ])>{{ $nomorTahap }}</span>
                            <div class="grid min-w-0 gap-1.5">
                                <h3 class="text-sm font-bold md:text-[0.9375rem]">{{ $judulTahap }}</h3>
                                @if ($keteranganTahap)
                                    <p class="text-[0.8125rem]/5 text-landing-muted">{{ $keteranganTahap }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section id="informasi-laporan" aria-label="Informasi laporan" class="static-panel mt-5 grid gap-4 p-[1.125rem] md:mt-[1.625rem] md:p-7">
                <nav aria-label="Pilih informasi laporan" class="grid grid-cols-2 gap-2.5 sm:flex">
                    <a href="{{ route('home.respons-pelaporan', $parameterLaporan) }}#informasi-laporan" @class([
                        'static-button min-h-11 px-2.5 text-center sm:min-w-[10.6875rem] sm:px-5 md:min-h-[2.625rem]',
                        'static-button-primary' => ! $detailAktif,
                        'static-button-outline bg-landing-page' => $detailAktif,
                    ]) @if (! $detailAktif) aria-current="page" @endif>Tindak Lanjut</a>
                    <a href="{{ route('home.respons-pelaporan', $parameterLaporan + ['tab' => 'detail']) }}#informasi-laporan" @class([
                        'static-button min-h-11 px-2.5 text-center sm:min-w-[9.8125rem] sm:px-5 md:min-h-[2.625rem]',
                        'static-button-primary' => $detailAktif,
                        'static-button-outline bg-landing-page' => ! $detailAktif,
                    ]) @if ($detailAktif) aria-current="page" @endif>Detail Laporan</a>
                </nav>

                @if ($detailAktif)
                    <dl class="grid min-w-0 gap-3.5 rounded-[0.625rem] bg-landing-selected p-[0.9375rem]">
                        @foreach ([
                            'Jenis kerusakan' => $laporan->jenis_kerusakan === \App\Enum\JenisKerusakan::Saluran ? 'Saluran' : 'Bangunan irigasi',
                            'Lokasi' => $laporan->lokasi ?: 'Belum diisi',
                            'Daerah irigasi' => $laporan->nama_daerah_irigasi,
                            'Keterangan' => $laporan->keterangan,
                        ] as $label => $nilai)
                            <div class="grid min-w-0 gap-1">
                                <dt class="text-sm font-bold text-landing-muted">{{ $label }}</dt>
                                <dd class="wrap-anywhere whitespace-pre-line text-[0.9375rem]">{{ $nilai }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <div class="grid gap-1.5 rounded-[0.625rem] bg-landing-selected p-[0.9375rem]">
                        @if (filled($laporan->tindak_lanjut))
                            <h2 class="font-landing-display text-lg/[1.15] font-bold tracking-landing-display md:text-[1.375rem]/[1.1]">Umpan balik laporan</h2>
                            <p class="wrap-anywhere whitespace-pre-line text-sm/5.5 text-landing-muted">{{ $laporan->tindak_lanjut }}</p>
                        @else
                            <h2 class="font-landing-display text-lg/[1.15] font-bold tracking-landing-display md:text-[1.375rem]/[1.1]">Belum ada umpan balik</h2>
                            <p class="text-sm/5.5 text-landing-muted">
                                {{ match ($tahapAktif) {
                                    1 => 'Laporan telah diterima. Informasi tindak lanjut akan muncul di sini setelah tersedia.',
                                    2 => 'Laporan sedang ditinjau. Informasi tindak lanjut akan muncul di sini setelah tersedia.',
                                    3 => 'Laporan selesai diproses. Umpan balik belum tersedia.',
                                } }}
                            </p>
                        @endif
                    </div>
                @endif
            </section>
        @elseif ($nomorPelaporan !== '')
            <div class="mt-6 text-center">
                <a href="{{ route('home.respons-pelaporan') }}#nomor-pelaporan" class="static-button static-button-outline">Coba Lagi</a>
            </div>
        @endif
    </div>
@endsection
