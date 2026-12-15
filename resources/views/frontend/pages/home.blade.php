@extends('frontend.layouts.index')

@section('title', 'Beranda')
@section('description', 'Jelajahi persebaran daerah irigasi, saluran, dan bangunan irigasi di Provinsi Maluku Utara.')

@section('content')
    <section aria-labelledby="hero-heading" class="static-hero static-shell grid items-center lg:grid-cols-[0.94fr_1fr]">
        <div class="static-hero-content lg:row-start-1">
            <h1 id="hero-heading"
                class="font-landing-display text-landing-hero-mobile font-bold tracking-landing-display max-sm:text-[clamp(2.25rem,11vw,2.6875rem)]/[1.05] lg:text-landing-hero">
                WebGIS Daerah Irigasi
            </h1>
            <p
                class="mt-2 font-landing-display text-[1.5625rem]/[1.875rem] font-bold tracking-landing-display text-landing-accent max-lg:text-[#dcebe4] lg:text-4xl">
                Provinsi Maluku Utara
            </p>
            <p
                class="mt-6 max-w-[31rem] text-landing-copy font-bold max-lg:max-w-[37rem] max-sm:leading-6 lg:mt-8 lg:text-landing-lead">
                Mengenal potensi, memantau sebaran, dan mengelola infrastruktur irigasi dalam satu peta digital.
            </p>
            <p class="mt-3 max-w-[32rem] text-base/6 text-landing-muted max-lg:max-w-[37rem] lg:text-landing-copy">
                Jelajahi sebaran daerah irigasi, jaringan saluran, dan infrastruktur pendukung untuk membantu perencanaan
                dan pengelolaan sumber daya air.
            </p>
            <div class="mt-6 grid gap-3 max-lg:mt-12 sm:flex">
                <a href="{{ route('home.peta') }}" class="static-button static-button-primary">
                    Jelajahi Peta Irigasi <span aria-hidden="true" class="text-lg leading-none">→</span>
                </a>
                <a href="#tentang" class="static-button static-button-outline">Lihat Informasi</a>
            </div>
        </div>
        <img src="{{ asset('assets/landing/saluran-irigasi.webp') }}"
            alt="Saluran irigasi di tepi lahan pertanian dengan pegunungan di kejauhan" width="1400" height="933"
            fetchpriority="high"
            class="static-hero-image w-full object-cover lg:col-start-2 lg:row-start-1 lg:aspect-[617/644] lg:rounded-[1.125rem]">
    </section>

    <section id="tentang" aria-labelledby="tentang-heading" class="scroll-mt-6 bg-landing-section">
        <div
            class="static-shell grid gap-5 py-landing-section-mobile md:grid-cols-[2fr_3fr] md:items-center md:gap-8 lg:py-landing-section">
            <h2 id="tentang-heading"
                class="font-landing-display text-landing-heading-mobile font-bold tracking-landing-display lg:max-w-72 lg:text-landing-heading">
                Tentang WebGIS
            </h2>
            <p
                class="max-w-3xl text-landing-copy text-landing-muted md:border-l md:border-landing-section-divider md:pl-7 lg:text-landing-lead">
                Situs ini menyediakan informasi kondisi dan persebaran daerah irigasi di Provinsi Maluku Utara, termasuk
                wilayah irigasi, jaringan saluran, dan bangunan pelengkap. Pilih area, saluran, atau titik bangunan di peta
                interaktif untuk melihat rincian.
            </p>
        </div>
    </section>

    <section id="pelaporan" aria-labelledby="pelaporan-heading" class="static-shell scroll-mt-6 py-16 lg:py-28">
        <div class="lg:text-center">
            <h2 id="pelaporan-heading"
                class="font-landing-display text-landing-heading-mobile font-bold tracking-landing-display lg:text-landing-heading">
                Pelaporan
            </h2>
            <p class="mt-2 text-landing-muted">Laporkan kerusakan dan ikuti tindak lanjutnya.</p>
        </div>

        <ol class="static-report-steps relative mx-auto mt-8 grid max-w-[72rem] gap-4 lg:mt-14 lg:gap-7">
            <li class="relative pl-9 lg:grid lg:grid-cols-2 lg:gap-14 lg:pl-0">
                <span aria-hidden="true" class="static-report-marker bg-landing-primary text-landing-on-primary">1</span>
                <div class="static-panel bg-landing-section lg:col-start-2">
                    <h3 class="font-landing-display text-xl font-bold md:text-2xl">Pelaporan Kerusakan</h3>
                    <p class="mt-2 max-w-prose text-base/6 text-landing-muted">
                        Kirim informasi lokasi, foto, dan keterangan kerusakan saluran atau bangunan irigasi.
                    </p>
                    <a href="{{ route('home.pelaporan-kerusakan') }}" class="static-button static-button-outline mt-4">
                        Laporkan Kerusakan <span aria-hidden="true" class="text-lg leading-none">→</span>
                    </a>
                </div>
            </li>
            <li class="relative pl-9 lg:grid lg:grid-cols-2 lg:gap-14 lg:pl-0">
                <span aria-hidden="true" class="static-report-marker">2</span>
                <div class="static-panel bg-landing-section">
                    <h3 class="font-landing-display text-xl font-bold md:text-2xl">Respons Pelaporan</h3>
                    <p class="mt-2 max-w-prose text-base/6 text-landing-muted">
                        Gunakan nomor pelaporan untuk melihat tindak lanjut laporan kerusakan yang sudah dikirim.
                    </p>
                    <a href="{{ route('home.respons-pelaporan') }}" class="static-button static-button-outline mt-4">
                        Lihat Respons <span aria-hidden="true" class="text-lg leading-none">→</span>
                    </a>
                </div>
            </li>
        </ol>
    </section>



    <section id="peta" aria-labelledby="peta-heading" class="scroll-mt-6 bg-landing-section">
        <div
            class="static-shell grid items-center gap-8 py-landing-section-mobile lg:grid-cols-[1fr_2.1fr] lg:gap-x-14 lg:py-landing-section">

            {{-- Kolom Kiri: Heading dan Tombol --}}
            <div class="flex flex-col justify-center">

                <h2 id="peta-heading"
                    class="font-landing-display text-landing-heading-mobile font-bold tracking-landing-display lg:text-[3rem]/[1.05]">
                    Peta 360 Irigasi Maluku Utara
                </h2>

                <p class="mt-3 max-w-[21rem] text-landing-muted">
                    Buka peta 360 untuk melihat visual irigasi.
                </p>

                <div class="mt-8">
                    <a href="{{ route('Peta360') }}" class="static-button static-button-primary w-full sm:w-auto">
                        Buka Peta 360
                        <span aria-hidden="true" class="text-lg leading-none">→</span>
                    </a>
                </div>

            </div>

            {{-- Kolom Kanan: Peta 360 --}}
            <div class="w-full overflow-hidden rounded-xl">
                <iframe id="tour-embedded" title="D.I. GANE TIMUR SP2"
                    src="https://tour.panoee.net/iframe/6b0a41429ecf682458ef5f0e?embedFullscreen=1&amp;embedVr=1&amp;embedGyro=1"
                    width="100%" height="440" frameborder="0" scrolling="no"
                    allow="autoplay; accelerometer; gyroscope; fullscreen; xr-spatial-tracking" loading="lazy"
                    allowfullscreen class="block w-full"></iframe>
            </div>

        </div>

        {{-- Panoee Gyroscope Script --}}
        <script>
            (function() {
                const iframeId = 'tour-embedded';
                const panoeeOrigin = 'https://tour.panoee.net';
                let iframeReady = false;

                function getMotionData(value, properties) {
                    if (!value) return null;

                    const result = {};

                    properties.forEach(function(property) {
                        result[property] =
                            typeof value[property] === 'number' ?
                            value[property] :
                            null;
                    });

                    return result;
                }

                function sendMotionData(payload) {
                    const iframe = document.getElementById(iframeId);

                    if (!iframe || !iframe.contentWindow) return;

                    iframe.contentWindow.postMessage(payload, panoeeOrigin);
                }

                const iframe = document.getElementById(iframeId);

                if (iframe) {
                    iframe.addEventListener('load', function() {
                        iframeReady = true;
                    });
                }

                window.addEventListener('message', function(event) {
                    if (
                        !iframeReady ||
                        !event.data ||
                        event.data.type !== 'devicemotion' ||
                        event.source !== window.parent
                    ) {
                        return;
                    }

                    sendMotionData(event.data);
                }, false);

                window.addEventListener('devicemotion', function(event) {
                    if (!iframeReady) return;

                    sendMotionData({
                        type: 'devicemotion',
                        deviceMotionEvent: {
                            acceleration: getMotionData(
                                event.acceleration,
                                ['x', 'y', 'z']
                            ),
                            accelerationIncludingGravity: getMotionData(
                                event.accelerationIncludingGravity,
                                ['x', 'y', 'z']
                            ),
                            rotationRate: getMotionData(
                                event.rotationRate,
                                ['alpha', 'beta', 'gamma']
                            ),
                            interval: typeof event.interval === 'number' ?
                                event.interval : 0,
                            timeStamp: event.timeStamp
                        }
                    });
                }, {
                    passive: true
                });
            })();
        </script>
    </section>



    {{-- section perhitungan --}}


    @php
        $metrics = [
            [
                'label' => 'Luas Baku',
                'value' => null,
                'unit' => 'hektare',
            ],
            [
                'label' => 'Luas Potensial',
                'value' => $dashboard['potential_area'] ?? 0,
                'unit' => 'hektare',
            ],
            [
                'label' => 'Luas Fungsional',
                'value' => $dashboard['functional_area'] ?? 0,
                'unit' => 'hektare',
            ],
            [
                'label' => 'Jumlah Daerah Irigasi',
                'value' => count($dashboard['irrigation_summary'] ?? []),
                'unit' => 'daerah irigasi',
            ],
        ];
    @endphp

    <section aria-labelledby="data-heading" class="static-shell py-landing-section-mobile lg:py-landing-section">

        <h2 id="data-heading"
            class="font-landing-display text-landing-heading-mobile font-bold tracking-landing-display lg:text-landing-heading">
            Dashboard Data Irigasi
        </h2>

        <p class="mt-2 text-landing-muted">
            Ringkasan data daerah irigasi Provinsi Maluku Utara.
        </p>

        <dl class="mt-6 grid grid-cols-2 border-t border-landing-section-divider pt-4 md:grid-cols-4">

            @foreach ($metrics as $metric)
                <div>
                    <dt class="text-sm text-landing-muted">
                        {{ $metric['label'] }}
                    </dt>

                    <dd class="mt-2 font-landing-display text-2xl font-bold">
                        {{ $metric['value'] !== null ? number_format(round((float) $metric['value']), 0, ',', '.') : '-' }}
                    </dd>

                    <span class="text-xs text-landing-muted">
                        {{ $metric['unit'] }}
                    </span>
                </div>
            @endforeach

        </dl>
    </section>

    {{-- akhir section perhitungan --}}

    <section aria-labelledby="ajakan-heading"
        class="static-shell mb-8 rounded-landing-map bg-landing-cta px-6 py-9 text-center lg:rounded-[1.25rem] lg:px-14 lg:py-12">
        <h2 id="ajakan-heading"
            class="mx-auto max-w-[43rem] text-balance font-landing-display text-[1.75rem]/[1.08] font-bold tracking-landing-display text-landing-cta-heading sm:text-4xl lg:text-[2.75rem]">
            Jelajahi Informasi Daerah Irigasi Maluku Utara
        </h2>
        <p class="mx-auto mt-4 max-w-[37rem] text-base/6 text-landing-cta-text">
            Temukan persebaran, kondisi, dan infrastruktur daerah irigasi untuk mendukung pemantauan, perencanaan, dan
            pengelolaan sumber daya air.
        </p>
        <a href="{{ route('home.peta') }}" class="static-button static-button-inverse mt-5 w-full sm:w-auto">
            Mulai Jelajahi Peta <span aria-hidden="true" class="text-lg leading-none">→</span>
        </a>
    </section>

@endsection
