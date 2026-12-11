@extends('dashboard-static.layout')

@section('title', 'Dashboard Data Irigasi')

@section('content')
    @php
        $metrics = [
            ['Luas Baku', 'Hektare (Ha)', 'orders'],
            ['Luas Potensial', 'Hektare (Ha)', 'revenue'],
            ['Luas Fungsional', 'Hektare (Ha)', 'conversion'],
            ['Jumlah Daerah Irigasi', 'Daerah Irigasi', 'orders'],
        ];
        $conditions = [
            ['Baik', 0, 73, 'success'],
            ['Rusak Ringan', 45, 18, 'warning'],
            ['Rusak Berat', 20, 9, 'danger'],
        ];
        $coverageCounts = [
            ['Total DI', 'dasher:text-heading'],
            ['Sudah Terdata', 'dasher:text-success-text'],
            ['Belum Terdata', 'dasher:text-danger-text'],
        ];
        $p3aStatuses = [
            ['P3A Aktif', '0 DI', 'success', 'dasher:bg-success-subtle dasher:text-success-text'],
            ['P3A Tidak Aktif', '0 DI', 'warning', 'dasher:bg-warning-subtle dasher:text-warning-text'],
            ['Belum Terdata', '0DI', 'secondary', 'dasher:bg-secondary-subtle dasher:text-secondary-text'],
        ];
    @endphp

    <div class="dasher:grid dasher:gap-4 dasher:md:gap-5">
        <div class="dasher:flex dasher:items-center dasher:justify-between dasher:gap-3">
            <div class="dasher:min-w-0">
                <h1 class="dasher:text-[1.375rem]/tight dasher:font-bold dasher:text-heading dasher:md:text-dashboard-title">
                    Dashboard Data Irigasi</h1>
                <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">Ringkasan kondisi dan pengelolaan daerah
                    irigasi</p>
            </div>
            <x-dasher.badge tone="success" class="dasher:shrink-0">Data Statis</x-dasher.badge>
        </div>

        <section aria-label="Ringkasan luas"
            class="dasher:grid dasher:grid-cols-1 dasher:gap-4 dasher:md:grid-cols-2 dasher:md:gap-5 dasher:xl:grid-cols-4">
            @foreach ($metrics as [$label, $unit, $variant])
                <x-dasher.metric-card :label="$label" value="0" :unit="$unit" :variant="$variant" />
            @endforeach
        </section>

        <div class="dasher:grid dasher:gap-4 dasher:xl:grid-cols-2">
            <x-dasher.card title="Jumlah Aset Irigasi">
                <div class="dasher:grid dasher:grid-cols-2 dasher:gap-3">
                    <div class="dasher:min-w-0 dasher:rounded-control dasher:bg-subtle dasher:p-2.5 dasher:md:p-3.5">
                        <p class="dasher:text-[0.8125rem] dasher:text-muted">Bangunan</p>
                        <p class="dasher:my-1 dasher:text-dashboard-metric dasher:font-bold dasher:text-heading">0</p>
                        <x-dasher.badge tone="success" compact>0 Baik</x-dasher.badge>
                    </div>
                    <div class="dasher:min-w-0 dasher:rounded-control dasher:bg-subtle dasher:p-2.5 dasher:md:p-3.5">
                        <p class="dasher:text-[0.8125rem] dasher:text-muted">Saluran</p>
                        <p class="dasher:my-1 dasher:text-dashboard-metric dasher:font-bold dasher:text-heading">0</p>
                        <x-dasher.badge tone="warning" compact>0 Perlu Perbaikan</x-dasher.badge>
                    </div>
                </div>

                <div class="dasher:mt-4 dasher:grid dasher:gap-3 dasher:border-t dasher:border-divider dasher:pt-4">
                    <h3 class="dasher:text-dashboard-label dasher:font-semibold dasher:text-heading">Kondisi Aset</h3>
                    @foreach ($conditions as [$label, $count, $percentage, $tone])
                        <div>
                            <div
                                class="dasher:mb-1 dasher:flex dasher:justify-between dasher:gap-2 dasher:text-[0.8125rem]">
                                <span>{{ $label }}</span>
                                <span class="dasher:font-semibold dasher:tabular-nums">{{ $count }}</span>
                            </div>
                            <x-dasher.progress :value="$percentage" :tone="$tone" />
                        </div>
                    @endforeach
                </div>
            </x-dasher.card>

            <x-dasher.card title="Cakupan Data">
                <div class="dasher:grid dasher:gap-4 dasher:text-center">
                    <div class="dasher:py-4 dasher:xl:py-9">
                        <p class="dasher:text-[2.5rem]/none dasher:font-bold dasher:text-success-text">0%</p>
                        <p class="dasher:mt-2 dasher:text-[0.8125rem] dasher:text-muted">Kelengkapan Data Irigasi</p>
                    </div>
                    <x-dasher.progress :value="85" size="coverage" />
                    <dl class="dasher:grid dasher:grid-cols-3 dasher:gap-2">
                        @foreach ($coverageCounts as [$label, $color])
                            <div class="dasher:flex dasher:min-w-0 dasher:flex-col-reverse dasher:gap-1">
                                <dt class="dasher:text-dashboard-small dasher:text-muted">{{ $label }}</dt>
                                <dd @class(['dasher:text-xl dasher:font-bold', $color])>0</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </x-dasher.card>
        </div>

        <x-dasher.card title="Status P3A per Daerah Irigasi">
            <div class="dasher:grid dasher:gap-3 dasher:md:grid-cols-3 dasher:md:gap-4">
                @foreach ($p3aStatuses as [$label, $value, $tone, $color])
                    <div @class([
                        'dasher:grid dasher:min-w-0 dasher:gap-2 dasher:rounded-control dasher:px-2.5 dasher:py-3',
                        $color,
                    ])>
                        <x-dasher.badge :tone="$tone" compact>{{ $label }}</x-dasher.badge>
                        <p class="dasher:text-dashboard-metric dasher:font-bold">{{ $value }}</p>
                    </div>
                @endforeach
            </div>
        </x-dasher.card>

        <x-dasher.table caption="Ringkasan Data per Daerah Irigasi">
            <x-slot:head>
                <tr class="dasher:whitespace-nowrap">
                    <th scope="col" class="dasher:w-16">No</th>
                    <th scope="col">Nama Daerah Irigasi</th>
                    <th scope="col" class="dasher:w-36">Luas Fungsional</th>
                    <th scope="col" class="dasher:w-29">Jumlah Aset</th>
                    <th scope="col" class="dasher:w-29">Status P3A</th>
                </tr>
            </x-slot:head>
            <tr>
                <td>1</td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
        </x-dasher.table>
    </div>
@endsection
