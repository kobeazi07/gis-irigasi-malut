@php($isProductionSurvey = request()->routeIs('survey.*'))
<!doctype html>
<html lang="id" data-dasher-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') · WebGIS Irigasi</title>

    {{-- PWA CONFIGURATION --}}
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#ffffff">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="WebGIS Irigasi">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="survey-store-url" content="{{ route('survey.store') }}">
    <meta name="survey-user-id" content="{{ auth()->id() }}">
    <link rel="icon" href="{{ asset('assets/landing/logo-malut.webp') }}" type="image/webp">

    <x-dasher.theme-bootstrap />

    @vite(['resources/css/dasher.css', 'resources/css/dashboard-static.css', 'resources/js/dasher.js', 'resources/js/dashboard-static.js'])


    @stack('page-assets')
</head>

<body class="dasher:bg-canvas dasher:font-dashboard dasher:text-body dasher:antialiased">
    <a href="#konten-dashboard"
        class="dasher:sr-only dasher:focus:not-sr-only dasher:focus:fixed dasher:focus:top-2 dasher:focus:left-2 dasher:focus:z-30 dasher:focus:rounded-control dasher:focus:bg-panel dasher:focus:px-4 dasher:focus:py-2">
        Lewati ke konten
    </a>

    <div class="dashboard-shell dasher:flex dasher:min-h-screen">
        <x-dasher.sidebar id="dashboard-sidebar"
            class="dashboard-sidebar dasher:sticky dasher:top-0 dasher:hidden dasher:h-dvh dasher:overflow-y-auto dasher:border-r dasher:border-divider dasher:md:block">
            <a href="{{ route('HalamanDashboard') }}"title="WebGIS Irigasi"
                class="dashboard-sidebar-brand dasher:mx-3 dasher:mt-3 dasher:flex dasher:min-h-11 dasher:items-center dasher:gap-2.5 dasher:rounded-control dasher:px-3 dasher:text-lg dasher:font-bold dasher:text-heading">
                <img src="{{ asset('assets/landing/logo-malut.webp') }}" alt="" width="28" height="32"
                    class="dasher:h-8 dasher:w-7 dasher:shrink-0 dasher:object-contain">
                <span class="dashboard-sidebar-label">WebGIS Irigasi</span>
            </a>
            @include('dashboard-static.partials.navigation')
        </x-dasher.sidebar>

        <div class="dasher:min-w-0 dasher:flex-1">
            <x-dasher.top-bar class="dasher:sticky dasher:top-0 dasher:z-10">
                <x-slot:start>
                    <x-dasher.button icon-only class="dasher:md:hidden" aria-label="Buka menu dashboard"
                        aria-controls="dashboard-mobile-menu" aria-expanded="false" data-dasher-dialog-trigger>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" stroke-linecap="round" class="dasher:size-5">
                            <path d="M3 6h18M3 12h18M3 18h18" />
                        </svg>
                    </x-dasher.button>
                    <x-dasher.button icon-only class="dashboard-sidebar-toggle" aria-label="Ciutkan sidebar"
                        aria-controls="dashboard-sidebar" aria-expanded="true" data-sidebar-toggle>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-5">
                            <path d="M4 5v14m4-7h12m-5-5 5 5-5 5" />
                        </svg>
                    </x-dasher.button>
                </x-slot:start>

                <x-slot:actions>
                    <x-dasher.button icon-only aria-label="Tema gelap" aria-pressed="false" data-dasher-theme-toggle>
                        <svg data-sun aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" class="dasher:size-5">
                            <circle cx="12" cy="12" r="4" />
                            <path
                                d="M12 2v2m0 16v2M2 12h2m16 0h2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4m0-14.2-1.4 1.4M6.3 17.7l-1.4 1.4" />
                        </svg>
                        <svg data-moon aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-5">
                            <path d="M20.9 13.4A9 9 0 0 1 10.6 3.1 9 9 0 1 0 20.9 13.4Z" />
                        </svg>
                    </x-dasher.button>
                    <x-dasher.button icon-only aria-label="Buka notifikasi" aria-controls="dashboard-notifications"
                        aria-expanded="false" data-dasher-dialog-trigger>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-5">
                            <path d="M6 9a6 6 0 1 1 12 0c0 6 2.5 6 2.5 8H3.5C3.5 15 6 15 6 9m4 11a2 2 0 0 0 4 0" />
                        </svg>
                    </x-dasher.button>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <x-dasher.button type="submit">Keluar</x-dasher.button>
                    </form>
                </x-slot:actions>
            </x-dasher.top-bar>

            <main id="konten-dashboard" tabindex="-1"
                class="dasher:px-4 dasher:pt-5 dasher:pb-7 dasher:md:px-7 dasher:md:pt-7 dasher:md:pb-8 dasher:xl:px-10 dasher:xl:pt-9 dasher:xl:pb-10">
                @yield('content')
            </main>
        </div>
    </div>

    <x-dasher.dialog id="dashboard-mobile-menu" title="WebGIS Irigasi" side="start">
        @include('dashboard-static.partials.navigation')
    </x-dasher.dialog>

    <x-dasher.dialog id="dashboard-notifications" title="Notifikasi">
        <div class="dasher:grid dasher:justify-items-center dasher:gap-2 dasher:px-4 dasher:py-10 dasher:text-center">
            <span
                class="dasher:mb-1 dasher:grid dasher:size-12 dasher:place-items-center dasher:rounded-full dasher:bg-subtle dasher:text-muted">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                    stroke-linecap="round" stroke-linejoin="round" class="dasher:size-6">
                    <path d="M6 9a6 6 0 1 1 12 0c0 6 2.5 6 2.5 8H3.5C3.5 15 6 15 6 9m4 11a2 2 0 0 0 4 0" />
                </svg>
            </span>
            <p class="dasher:font-semibold dasher:text-heading">Belum ada notifikasi</p>
            <p class="dasher:text-dashboard-label dasher:text-muted">Pembaruan akan muncul di panel ini.</p>
        </div>
    </x-dasher.dialog>
    {{-- PWA Service Worker Registration --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', async () => {
                try {
                    const registration = await navigator.serviceWorker.register('/sw.js', {
                        scope: '/'
                    });

                    console.log(
                        'PWA Service Worker aktif:',
                        registration.scope
                    );

                } catch (error) {
                    console.error(
                        'PWA Service Worker gagal didaftarkan:',
                        error
                    );
                }
            });
        }
    </script>
</body>

</html>
