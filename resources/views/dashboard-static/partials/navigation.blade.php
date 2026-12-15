@php
    $menu = [
        [
            'Dashboard',
            route($isProductionSurvey ? 'HalamanDashboard' : 'HalamanDashboard'),
            request()->routeIs('HalamanDashboard'),
            'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        ],
        // ['Manajemen SHP', $isProductionSurvey ? route('HalamanSHP') : null, false, 'M6 3h8l4 4v14H6zM14 3v5h4'],
        ['Manajemen SHP', route('HalamanSHP'), request()->routeIs('HalamanSHP'), 'M6 3h8l4 4v14H6zM14 3v5h4'],
        [
            'Manajemen Laporan',
            route('AdminLaporan'),
            request()->routeIs('AdminLaporan'),
            'M9
             3h6l4 4v14H5V3h4zm5 0v5h5M8 12h8M8 16h8',
        ],
        [
            'Manajemen Peta 360',
            route('HalamanAdminmaps'),
            request()->routeIs('HalamanAdminmaps'),
            'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        ],
        [
            'Manajemen User',
            route('HalamanAdminUsers'),
            request()->routeIs('HalamanAdminUsers'),
            'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM20 8v6M23 11h-6',
        ],
        [
            'Manajemen Data P3A',
            route('p3a.index'),
            request()->routeIs('p3a.index'),
            'M3 21h18M5 21V7l8-4 8 4v14M9 21v-6h6v6M9 9h.01M15 9h.01M9 12h.01M15 12h.01',
        ],
        // ['Aplikasi Survey', route('HalamanISurvey'), $isProductionSurvey, 'M8 4H5v17h14V4h-3M8 2h8v5H8zM8 11h8M8 15h8'],
        // [
        //     'Settings',
        //     null,
        //     false,
        //     'm9 4 1-2h4l1 2 2 1 2 .2 2 3-1 2v3l1 2-2 3-2 .2-2 1-1 2h-4l-1-2-2-1-2-.2-2-3 1-2v-3l-1-2 2-3 2-.2zM15 12a3 3 0 1 0-6 0 3 3 0 0 0 6 0z',
        // ],

        // [
        //     'Dashboard',
        //     route($isProductionSurvey ? 'HalamanDashboard' : 'dashboard.overview'),
        //     request()->routeIs('dashboard.overview'),
        //     'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        // ],
        // ['Manajemen SHP', $isProductionSurvey ? route('HalamanSHP') : null, false, 'M6 3h8l4 4v14H6zM14 3v5h4'],
        // [
        //     'Peta GIS',
        //     $isProductionSurvey ? route('HalamanMap') : null,
        //     false,
        //     'm3 6 6-3 6 3 6-3v15l-6 3-6-3-6 3zM9 3v15M15 6v15',
        // ],
        ['Aplikasi Survey', route('survey.index'), $isProductionSurvey, 'M8 4H5v17h14V4h-3M8 2h8v5H8zM8 11h8M8 15h8'],
        // [
        //     'Settings',
        //     null,
        //     false,
        //     'm9 4 1-2h4l1 2 2 1 2 .2 2 3-1 2v3l1 2-2 3-2 .2-2 1-1 2h-4l-1-2-2-1-2-.2-2-3 1-2v-3l-1-2 2-3 2-.2zM15 12a3 3 0 1 0-6 0 3 3 0 0 0 6 0z',
        // ],
        // Manajemen Maps
    ];

@endphp

<nav aria-label="Menu dashboard" class="dasher:px-3 dasher:py-3">
    <p
        class="dashboard-sidebar-heading dasher:px-3 dasher:pb-2 dasher:text-[0.6875rem] dasher:font-bold dasher:text-muted">
        SYSTEM</p>
    <ul class="dasher:grid dasher:gap-1">
        @foreach ($menu as [$label, $href, $active, $path])
            <li>
                <x-dasher.nav-item :label="$label" :href="$href" :active="$active" :title="$label"
                    class="dashboard-sidebar-item">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round" class="dasher:size-5 dasher:shrink-0">
                        <path d="{{ $path }}" />
                    </svg>
                </x-dasher.nav-item>
            </li>
        @endforeach
    </ul>
</nav>
