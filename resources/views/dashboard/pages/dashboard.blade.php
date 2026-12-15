@extends('dashboard-static.layout')

@section('title', 'Dashboard Data Irigasi')

@section('content')
    @php
        $details = collect($dashboard['details'] ?? []);
        $irrigationSummary = $dashboard['irrigation_summary'] ?? [];
        $totalFeatures = (int) ($dashboard['total_features'] ?? 0);
        $totalDI = count($irrigationSummary);

        $categoryDefinitions = [
            ['key' => 'fungsional', 'label' => 'Fungsional', 'tone' => 'success'],
            ['key' => 'potensial', 'label' => 'Potensial', 'tone' => 'primary'],
            ['key' => 'saluran', 'label' => 'Saluran', 'tone' => 'warning'],
        ];

        $categoryCounts = $details->groupBy('category')->map(fn($items) => $items->sum('feature_count'));

        $metrics = [
            ['Luas Baku', '—', 'Data belum tersedia', 'orders'],
            [
                'Luas Potensial',
                number_format($dashboard['potential_area'] ?? 0, 2, ',', '.'),
                'Hektare (Ha)',
                'revenue',
            ],
            [
                'Luas Fungsional',
                number_format($dashboard['functional_area'] ?? 0, 2, ',', '.'),
                'Hektare (Ha)',
                'conversion',
            ],
            ['Jumlah Daerah Irigasi', $totalDI, 'Daerah Irigasi', 'orders'],
        ];

        $totalCanalKm = ($dashboard['canal_length'] ?? 0) / 1000;

        $formatArea = fn($value) => number_format((float) $value, 2, ',', '.');
        $formatLength = fn($value) => number_format((float) $value / 1000, 2, ',', '.');
    @endphp

    <div class="dasher:grid dasher:gap-4 dasher:md:gap-5">

        {{-- HEADER --}}
        <div class="dasher:flex dasher:items-center dasher:justify-between dasher:gap-3">
            <div class="dasher:min-w-0">
                <h1 class="dasher:text-[1.375rem]/tight dasher:font-bold dasher:text-heading dasher:md:text-dashboard-title">
                    Dashboard Data Irigasi
                </h1>
                <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">
                    Ringkasan data daerah irigasi dari ArcGIS Online
                </p>
            </div>

            <x-dasher.badge tone="success" class="dasher:shrink-0">
                Data ArcGIS
            </x-dasher.badge>
        </div>

        {{-- ERROR NOTIFICATION --}}
        @if (!empty($dashboard['errors']))
            <div class="dasher:rounded-control dasher:bg-warning-subtle dasher:p-3">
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
        <section aria-label="Ringkasan luas"
            class="dasher:grid dasher:grid-cols-1 dasher:gap-4 dasher:md:grid-cols-2 dasher:md:gap-5 dasher:xl:grid-cols-4">

            @foreach ($metrics as [$label, $value, $unit, $variant])
                <x-dasher.metric-card :label="$label" :value="$value" :unit="$unit" :variant="$variant" />
            @endforeach

        </section>


        {{-- KLASIFIKASI KONDISI BANGUNAN --}}
        <div class="dasher:grid dasher:gap-4">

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
        <x-dasher.card title="Ketersediaan Data Tambahan">
            <div class="dasher:grid dasher:gap-3 dasher:md:grid-cols-3">

                <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3">
                    <p class="dasher:text-sm dasher:font-semibold dasher:text-heading">
                        Luas Baku
                    </p>
                    <x-dasher.badge tone="secondary" compact>
                        Belum tersedia
                    </x-dasher.badge>
                </div>

                <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3">
                    <p class="dasher:text-sm dasher:font-semibold dasher:text-heading">
                        Kondisi Aset
                    </p>
                    <x-dasher.badge tone="secondary" compact>
                        Belum tersedia
                    </x-dasher.badge>
                </div>

                <div class="dasher:rounded-control dasher:bg-subtle dasher:p-3">
                    <p class="dasher:text-sm dasher:font-semibold dasher:text-heading">
                        Data P3A
                    </p>
                    <x-dasher.badge tone="secondary" compact>
                        Belum tersedia
                    </x-dasher.badge>
                </div>

            </div>
        </x-dasher.card>

        {{-- TABEL PER DI --}}
        <x-dasher.table caption="Ringkasan Data per Daerah Irigasi">

            <x-slot:head>
                <tr class="dasher:whitespace-nowrap">
                    <th scope="col" class="dasher:w-16">No</th>
                    <th scope="col">Nama Daerah Irigasi</th>
                    <th scope="col">Luas Fungsional</th>
                    <th scope="col">Luas Potensial</th>
                    <th scope="col">Jumlah Fitur</th>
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
                        {{ number_format($di['feature_count'], 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $formatLength($di['canal_length']) }} km
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="6" class="dasher:py-5 dasher:text-center dasher:text-muted">
                        Belum ada data daerah irigasi.
                    </td>
                </tr>
            @endforelse

        </x-dasher.table>

    </div>
@endsection
