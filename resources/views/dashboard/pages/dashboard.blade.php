@extends('dashboard-static.layout')

@section('title', 'Dashboard Data Irigasi')

@section('content')
    @php
        $details = collect($dashboard['details'] ?? []);
        $irrigationSummary = $dashboard['irrigation_summary'] ?? [];

        $formatArea = fn($value) => number_format((float) $value, 2, ',', '.');
        $formatLength = fn($value) => number_format((float) $value / 1000, 2, ',', '.');
    @endphp

    {{-- HEADER --}}
    <div class="dasher:grid dasher:gap-4 dasher:mt-4 dasher:mb-6">


        <div class="dasher:flex dasher:flex-col dasher:gap-4 dasher:md:flex-row dasher:md:items-center">

            {{-- JUDUL DASHBOARD --}}
            <div class="dasher:min-w-0">
                <h1 class="dasher:text-[1.375rem]/tight dasher:font-bold dasher:text-heading dasher:md:text-dashboard-title">
                    Dashboard Data Irigasi
                </h1>

                <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">
                    Ringkasan data daerah irigasi dari ArcGIS Online
                </p>
            </div>

            {{-- BADGE DAN TOMBOL EXPORT DI PALING KANAN --}}
            <div class="dasher:ml-auto dasher:flex dasher:flex-wrap dasher:items-center dasher:gap-2">

                <x-dasher.badge tone="success" class="dasher:shrink-0">
                    Data ArcGIS
                </x-dasher.badge>

                <a href="{{ route('dashboard.export.pdf', ['jenis_data' => 'Baru']) }}"
                    style="display:inline-flex; align-items:center; gap:8px; padding:9px 16px; background-color:#2563eb; color:#fff; font-size:13px; font-weight:600; border-radius:8px; text-decoration:none; box-shadow:0 2px 4px rgba(0,0,0,.12);">
                    <i class="fa-solid fa-file-pdf"></i>
                    Export Data Baru
                </a>

                <a href="{{ route('dashboard.export.pdf', ['jenis_data' => 'Awal']) }}"
                    style="display:inline-flex; align-items:center; gap:8px; padding:9px 16px; background-color:#059669; color:#fff; font-size:13px; font-weight:600; border-radius:8px; text-decoration:none; box-shadow:0 2px 4px rgba(0,0,0,.12);">
                    <i class="fa-solid fa-file-pdf"></i>
                    Export Data Awal
                </a>

            </div>

        </div>


        {{-- NAVIGATION TAB --}}
        <div class="dasher:border-b dasher:border-divider">

            <nav class="dasher:flex dasher:gap-6" aria-label="Jenis Data Irigasi">

                {{-- DATA BARU --}}
                <a href="{{ route('HalamanDashboard', ['jenis_data' => 'Baru']) }}" @class([
                    'dasher:border-b-2 dasher:pb-3 dasher:text-sm dasher:font-semibold dasher:transition-colors',
                    'dasher:border-primary dasher:text-primary' => $jenisData === 'Baru',
                    'dasher:border-transparent dasher:text-muted hover:dasher:text-heading' =>
                        $jenisData !== 'Baru',
                ])>
                    Data Baru
                </a>

                {{-- DATA AWAL --}}
                <a href="{{ route('HalamanDashboard', ['jenis_data' => 'Awal']) }}" @class([
                    'dasher:border-b-2 dasher:pb-3 dasher:text-sm dasher:font-semibold dasher:transition-colors',
                    'dasher:border-primary dasher:text-primary' => $jenisData === 'Awal',
                    'dasher:border-transparent dasher:text-muted hover:dasher:text-heading' =>
                        $jenisData !== 'Awal',
                ])>
                    Data Awal
                </a>

            </nav>

        </div>

        {{-- INFORMASI TAB AKTIF --}}
        <div class="dasher:flex dasher:items-center dasher:gap-2">

            <x-dasher.badge :tone="$jenisData === 'Baru' ? 'success' : 'primary'">
                Data {{ $jenisData }}
            </x-dasher.badge>

            <span class="dasher:text-xs dasher:text-muted">
                Menampilkan statistik {{ strtolower($jenisData) }} dari GIS Layer.
            </span>

        </div>

    </div>

    {{-- ERROR NOTIFICATION --}}
    @if (!empty($dashboard['errors']))
        <div class="dasher:my-4 dasher:rounded-control dasher:bg-warning-subtle dasher:p-3">

            <p class="dasher:text-sm dasher:font-semibold">
                Terdapat {{ count($dashboard['errors']) }} layer yang gagal diproses.
            </p>

            <p class="dasher:mt-1 dasher:text-xs">
                Beberapa informasi dashboard mungkin belum lengkap.
                Silakan periksa log aplikasi.
            </p>

        </div>
    @endif

    {{-- METRICS --}}
    <section aria-label="Ringkasan data irigasi {{ $jenisData }}"
        class="dasher:my-6 dasher:grid dasher:grid-cols-1 dasher:gap-4 dasher:md:grid-cols-2 dasher:md:gap-5 dasher:xl:grid-cols-4">

        @foreach ($metrics as [$label, $value, $unit, $variant])
            <x-dasher.metric-card :label="$label" :value="$value" :unit="$unit" :variant="$variant" />
        @endforeach

    </section>

    {{-- KLASIFIKASI KONDISI BANGUNAN --}}
    <div class="dasher:my-6 dasher:grid dasher:gap-4">

        <x-dasher.card title="Klasifikasi Kondisi Bangunan">

            <div class="dasher:grid dasher:gap-4">

                {{-- TOTAL BANGUNAN --}}
                <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3 dasher:md:p-4">

                    <p class="dasher:text-[0.8125rem] dasher:text-muted">
                        Total Bangunan Terdata
                    </p>

                    <p class="dasher:my-1 dasher:text-dashboard-metric dasher:font-bold dasher:text-heading">
                        {{ number_format($totalSurveyBuildings, 0, ',', '.') }}
                    </p>

                    <x-dasher.badge tone="success" compact>
                        Data Survei ArcGIS
                    </x-dasher.badge>

                </div>

                {{-- PESAN ERROR --}}
                @if ($surveyError)
                    <div class="dasher:rounded-control dasher:bg-warning-subtle dasher:p-3">
                        <p class="dasher:text-sm">
                            {{ $surveyError }}
                        </p>
                    </div>
                @endif

                {{-- DISTRIBUSI KONDISI BANGUNAN --}}
                <div class="dasher:grid dasher:gap-4">

                    <h3 class="dasher:text-dashboard-label dasher:font-semibold dasher:text-heading">
                        Distribusi Kondisi Bangunan
                    </h3>

                    @forelse ($buildingConditionSummary as $condition)
                        <div>

                            <div
                                class="dasher:mb-1 dasher:flex dasher:items-center dasher:justify-between dasher:gap-3 dasher:text-[0.8125rem]">

                                <span class="dasher:font-medium dasher:text-heading">
                                    {{ $condition['label'] }}
                                </span>

                                <div class="dasher:flex dasher:items-center dasher:gap-2">

                                    <span class="dasher:font-semibold dasher:tabular-nums">
                                        {{ number_format($condition['count'], 0, ',', '.') }}
                                    </span>

                                    <span class="dasher:text-muted">
                                        ({{ number_format($condition['percentage'], 1, ',', '.') }}%)
                                    </span>

                                </div>

                            </div>

                            <x-dasher.progress :value="$condition['percentage']" :tone="$condition['tone']" />

                        </div>

                    @empty

                        <p class="dasher:py-4 dasher:text-center dasher:text-muted dasher:text-sm">
                            Belum ada data kondisi bangunan.
                        </p>
                    @endforelse

                </div>

                <p class="dasher:border-t dasher:border-divider dasher:pt-3 dasher:text-xs dasher:text-muted">
                    Klasifikasi berdasarkan atribut
                    <strong>kondisi_bangunan</strong>
                    dari data survei ArcGIS Online.
                </p>

            </div>

        </x-dasher.card>

    </div>

    {{-- DATA YANG BELUM TERSEDIA --}}
    <x-dasher.card title="Ketersediaan Data Tambahan" class="dasher:my-6">

        <div class="dasher:grid dasher:gap-3 dasher:md:grid-cols-3">

            {{-- TOTAL BANGUNAN --}}
            <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3">

                <p class="dasher:text-sm dasher:font-semibold dasher:text-heading">
                    Total Bangunan
                </p>

                <p class="dasher:mt-2 dasher:text-2xl dasher:font-bold dasher:text-heading dasher:tabular-nums">
                    {{ number_format($asset['total'], 0, ',', '.') }}
                </p>

                <p class="dasher:mt-1 dasher:text-xs dasher:text-muted">
                    Seluruh data bangunan tersurvei
                </p>

            </div>

            {{-- JENIS BANGUNAN --}}
            @foreach ($asset['by_type'] as $type)
                <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3">

                    <p class="dasher:text-sm dasher:font-semibold dasher:text-heading">
                        {{ $type['label'] }}
                    </p>

                    <p class="dasher:mt-2 dasher:text-2xl dasher:font-bold dasher:text-heading dasher:tabular-nums">
                        {{ number_format($type['count'], 0, ',', '.') }}
                    </p>

                    <p class="dasher:mt-1 dasher:text-xs dasher:text-muted">
                        Jumlah aset terdata
                    </p>

                </div>
            @endforeach

        </div>

    </x-dasher.card>

    {{-- STATISTIK P3A --}}
    <div class="dasher:my-6">

        <x-dasher.card title="Statistik P3A">

            <div class="dasher:grid dasher:gap-3 dasher:md:grid-cols-2">

                {{-- TOTAL P3A --}}
                <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3">

                    <p class="dasher:text-sm dasher:font-semibold dasher:text-heading">
                        Total P3A
                    </p>

                    <p class="dasher:mt-2 dasher:text-2xl dasher:font-bold dasher:text-heading dasher:tabular-nums">
                        {{ number_format($p3aSummary['total'], 0, ',', '.') }}
                    </p>

                    <p class="dasher:mt-1 dasher:text-xs dasher:text-muted">
                        Jumlah kelompok terdaftar
                    </p>

                </div>

                {{-- TOTAL LUAS LAYANAN --}}
                <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3">

                    <p class="dasher:text-sm dasher:font-semibold dasher:text-heading">
                        Total Luas Layanan
                    </p>

                    <p class="dasher:mt-2 dasher:text-2xl dasher:font-bold dasher:text-heading dasher:tabular-nums">
                        {{ number_format($p3aSummary['total_luas'], 0, ',', '.') }}
                    </p>

                    <p class="dasher:mt-1 dasher:text-xs dasher:text-muted">
                        Hektare (ha)
                    </p>

                </div>

                {{-- JUMLAH DESA --}}
                <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3">

                    <p class="dasher:text-sm dasher:font-semibold dasher:text-heading">
                        Jumlah Desa
                    </p>

                    <p class="dasher:mt-2 dasher:text-2xl dasher:font-bold dasher:text-heading dasher:tabular-nums">
                        {{ number_format($p3aSummary['total_desa'], 0, ',', '.') }}
                    </p>

                    <p class="dasher:mt-1 dasher:text-xs dasher:text-muted">
                        Wilayah terdata
                    </p>

                </div>

                {{-- JUMLAH KECAMATAN --}}
                <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3">

                    <p class="dasher:text-sm dasher:font-semibold dasher:text-heading">
                        Jumlah Kecamatan
                    </p>

                    <p class="dasher:mt-2 dasher:text-2xl dasher:font-bold dasher:text-heading dasher:tabular-nums">
                        {{ number_format($p3aSummary['total_kecamatan'], 0, ',', '.') }}
                    </p>

                    <p class="dasher:mt-1 dasher:text-xs dasher:text-muted">
                        Wilayah terdata
                    </p>

                </div>

            </div>

        </x-dasher.card>

    </div>

    {{-- TABEL PER DI --}}
    <div class="dasher:mt-6 dasher:mb-4">

        <x-dasher.table caption="Ringkasan Data per Daerah Irigasi">

            <x-slot:head>
                <tr class="dasher:whitespace-nowrap">
                    <th scope="col" class="dasher:w-16">No</th>
                    <th scope="col">Nama Daerah Irigasi</th>
                    <th scope="col">Luas Fungsional</th>
                    <th scope="col">Luas Potensial</th>
                    <th scope="col">Panjang Saluran</th>
                </tr>
            </x-slot:head>

            @forelse ($irrigationSummary as $di)
                @php
                    $diKey = preg_replace('/\s+/', ' ', trim(strtolower(str_replace(['-', '_'], ' ', $di['name']))));

                    $hasFunctionalData = $details->contains(function ($detail) use ($diKey) {
                        $detailKey = preg_replace(
                            '/\s+/',
                            ' ',
                            trim(strtolower(str_replace(['-', '_'], ' ', (string) $detail['irrigation_area']))),
                        );

                        return $detailKey === $diKey && $detail['category'] === 'fungsional';
                    });

                    $hasPotentialData = $details->contains(function ($detail) use ($diKey) {
                        $detailKey = preg_replace(
                            '/\s+/',
                            ' ',
                            trim(strtolower(str_replace(['-', '_'], ' ', (string) $detail['irrigation_area']))),
                        );

                        return $detailKey === $diKey && $detail['category'] === 'potensial';
                    });
                @endphp

                <tr>
                    <td>{{ $loop->iteration }}</td>

                    <td class="dasher:font-semibold">
                        {{ $di['name'] }}
                    </td>

                    <td>
                        {{ $hasFunctionalData ? $formatArea($di['functional_area']) . ' Ha' : '—' }}
                    </td>

                    <td>
                        {{ $hasPotentialData ? $formatArea($di['potential_area']) . ' Ha' : '—' }}
                    </td>

                    <td>
                        {{ $formatLength($di['canal_length']) }} km
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="5" class="dasher:py-5 dasher:text-center dasher:text-muted">
                        Belum ada data daerah irigasi.
                    </td>
                </tr>
            @endforelse

        </x-dasher.table>

    </div>

@endsection
