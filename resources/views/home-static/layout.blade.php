<!doctype html>
<html lang="id" data-landing-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'WebGIS Daerah Irigasi Provinsi Maluku Utara.')">
    <title>@yield('title') · WebGIS Irigasi Maluku Utara</title>
    <link rel="icon" href="{{ asset('assets/landing/logo-malut.webp') }}" type="image/webp">
    <script>
        const mountLandingThemeToggle = (() => {
            const root = document.documentElement;
            const themeKey = 'webgis-landing-theme';

            const readTheme = () => {
                try {
                    return window.localStorage.getItem(themeKey) === 'dark' ? 'dark' : 'light';
                } catch {
                    return root.dataset.landingTheme;
                }
            };

            root.dataset.landingTheme = readTheme();

            return (toggle) => {
                const applyTheme = (theme) => {
                    root.dataset.landingTheme = theme;
                    toggle.setAttribute('aria-pressed', String(theme === 'dark'));
                };

                applyTheme(root.dataset.landingTheme);
                toggle.disabled = false;
                window.addEventListener('pageshow', (event) => {
                    if (event.persisted) {
                        applyTheme(readTheme());
                    }
                });

                toggle.addEventListener('click', () => {
                    const theme = root.dataset.landingTheme === 'dark' ? 'light' : 'dark';
                    applyTheme(theme);

                    try {
                        window.localStorage.setItem(themeKey, theme);
                    } catch {
                        // Keep the selected theme for this page even without storage.
                    }
                });
            };
        })();
    </script>
    @vite('resources/css/home-static.css')
    @fonts(['webgis-body', 'webgis-display'])
</head>
<body class="flex min-h-screen flex-col bg-landing-page font-landing-body text-landing-text antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:absolute focus:z-30 focus:rounded-lg focus:bg-landing-panel focus:px-4 focus:py-3">
        Lewati ke konten
    </a>

    @hasSection('standalone')
        @yield('standalone')
    @else
    @php
        $reportLinks = [
            'landing.pelaporan-kerusakan-static' => 'Pelaporan Kerusakan',
            'landing.respons-pelaporan-static' => 'Respons Pelaporan',
        ];
    @endphp

    <header class="border-b border-landing-divider">
        <div class="static-shell relative flex min-h-[4.5rem] items-center justify-between gap-3 md:gap-4 lg:min-h-[5.25rem] lg:gap-6">
            <a href="{{ route('landing.home-static') }}" class="flex min-h-11 min-w-0 items-center gap-2 text-landing-identity sm:gap-3">
                <img src="{{ asset('assets/landing/logo-malut.webp') }}" alt="Lambang Maluku Utara" width="36" height="42" class="w-8 shrink-0 lg:w-9">
                <span class="grid">
                    <strong class="font-landing-display text-lg leading-tight lg:text-xl">WebGIS Irigasi</strong>
                    <span class="text-[0.8125rem] font-medium text-landing-muted">Provinsi Maluku Utara</span>
                </span>
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-8 text-sm md:flex lg:absolute lg:left-1/2 lg:-translate-x-1/2 lg:gap-10">
                <a class="static-nav-link" href="{{ route('landing.home-static') }}" @if (request()->routeIs('landing.home-static')) aria-current="page" @endif>Home</a>
                <a class="static-nav-link">Peta Interaktif</a>
                <details class="group relative">
                    <summary class="static-nav-link cursor-pointer list-none">
                        Laporan
                        <span aria-hidden="true" class="size-1.5 rotate-45 border-r border-b group-open:rotate-225"></span>
                    </summary>
                    <div class="absolute top-full right-0 z-10 grid w-max min-w-52 rounded-landing-card border border-landing-divider bg-landing-panel p-2">
                        @foreach ($reportLinks as $name => $label)
                            <a class="static-nav-link rounded-lg px-3 hover:bg-landing-selected" href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
                        @endforeach
                    </div>
                </details>
                <a class="static-nav-link" href="{{ route('landing.home-static') }}#tentang">Tentang</a>
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                @include('home-static.partials.theme-toggle')
                <a href="{{ route('landing.login-static') }}" class="static-button static-button-primary hidden md:inline-flex">Masuk</a>
                <details class="group md:hidden">
                    <summary class="static-button-icon static-button-outline list-none">
                        <span class="sr-only">Menu navigasi</span>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            class="size-[1.125rem]">
                            <path d="M3 6h18M3 12h18M3 18h18"/>
                        </svg>
                    </summary>
                    <nav aria-label="Navigasi mobile" class="absolute inset-x-0 top-full z-10 grid rounded-b-landing-card border border-landing-divider bg-landing-panel p-3">
                        <a class="static-nav-link px-3" href="{{ route('landing.home-static') }}" @if (request()->routeIs('landing.home-static')) aria-current="page" @endif>Home</a>
                        <a class="static-nav-link px-3">Peta Interaktif</a>
                        @foreach ($reportLinks as $name => $label)
                            <a class="static-nav-link px-3" href="{{ route($name) }}" @if (request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
                        @endforeach
                        <a class="static-nav-link px-3" href="{{ route('landing.home-static') }}#tentang">Tentang</a>
                        <a class="static-nav-link px-3" href="{{ route('landing.login-static') }}">Masuk</a>
                    </nav>
                </details>
            </div>
        </div>
    </header>

    <main id="konten-utama" tabindex="-1" class="grow">
        @yield('content')
    </main>

    <footer class="border-t border-landing-divider">
        <p class="static-shell py-6 text-center text-sm text-landing-muted">© 2026 BAPPEDA Provinsi Maluku Utara</p>
    </footer>
    @endif
</body>
</html>
