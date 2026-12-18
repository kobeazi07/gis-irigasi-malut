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

    <link rel="icon" href="{{ asset('assets/landing/logo-malut.webp') }}" type="image/webp">

    <x-dasher.theme-bootstrap />

    @vite(['resources/css/dasher.css', 'resources/css/dashboard-static.css', 'resources/css/dashboard-survey-static.css', 'resources/js/dasher.js', 'resources/js/dashboard-static.js', 'resources/js/dashboard-survey-static.js'])

    @stack('page-assets')

    {{-- @stack('page-assets') --}}
</head>

<body class="dasher:min-h-screen dasher:bg-canvas dasher:font-dashboard dasher:text-body dasher:antialiased">
    <a href="#dasher-kit-content"
        class="dasher:sr-only dasher:focus:not-sr-only dasher:focus:fixed dasher:focus:z-40 dasher:focus:bg-panel dasher:focus:p-3">Lewati
        ke konten</a>
    <header class="dasher:sticky dasher:top-0 dasher:z-20 dasher:border-b dasher:border-divider dasher:bg-canvas">
        <div
            class="dasher:mx-auto dasher:flex dasher:min-h-16 dasher:max-w-7xl dasher:items-center dasher:justify-between dasher:gap-3 dasher:px-4 dasher:md:px-8">
            <a href="{{ route('HalamanDashboard') }}"
                class="dasher:flex dasher:items-center dasher:gap-2 dasher:font-bold dasher:text-heading">
                <img src="{{ asset('assets/dasher-kit/logo.png') }}" alt="" width="28" height="28">
                Dasher UI Kit
            </a>
            <div class="dasher:flex dasher:items-center dasher:gap-1">
                <a href="{{ route('HalamanDashboard') }}"
                    class="dasher:rounded-control dasher:px-2 dasher:py-3 dasher:text-dashboard-label dasher:font-semibold dasher:text-primary-text">Dashboard</a>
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
            </div>
        </div>
    </header>
    <main id="dasher-kit-content" tabindex="-1"
        class="dasher:mx-auto dasher:max-w-7xl dasher:px-4 dasher:py-8 dasher:md:px-8 dasher:md:py-10">
        @yield('content')
    </main>
</body>

</html>
