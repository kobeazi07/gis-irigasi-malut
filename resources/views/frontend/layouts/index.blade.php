<!doctype html>
<html lang="id" data-landing-theme="light" class="scroll-pt-[4.5625rem] lg:scroll-pt-[5.3125rem]">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'WebGIS Daerah Irigasi Provinsi Maluku Utara.')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- DEBUG CSRF -->
    <meta name="csrf-debug" content="{{ csrf_token() }}">
    <title>@yield('title') · WebGIS Irigasi Maluku Utara</title>
    <link rel="icon" href="{{ asset('assets/landing/logo-malut.webp') }}" type="image/webp">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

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

        document.addEventListener('DOMContentLoaded', () => {
            const menus = document.querySelectorAll('.static-report-menu, .static-mobile-menu');

            menus.forEach((menu) => {
                menu.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape' && menu.open) {
                        event.preventDefault();
                        menu.open = false;
                        menu.querySelector('summary').focus();
                    }
                });
            });

            document.addEventListener('click', (event) => {
                menus.forEach((menu) => {
                    if (menu.open && (!menu.contains(event.target) || event.target.closest(
                            'a[href]'))) {
                        menu.open = false;
                    }
                });
            });
        }, {
            once: true
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <!-- JavaScript DataTables -->
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.5/js/dataTables.bootstrap5.min.js"></script>

    <script src="https://js.arcgis.com/4.32/"></script>

    @vite('resources/css/home-static.css')
    @fonts(['webgis-body', 'webgis-display'])
</head>

<body class="flex min-h-screen flex-col bg-landing-page font-landing-body text-landing-text antialiased">
    <a href="#konten-utama"
        class="sr-only focus:not-sr-only focus:absolute focus:z-30 focus:rounded-lg focus:bg-landing-panel focus:px-4 focus:py-3">
        Lewati ke konten
    </a>

    @hasSection('standalone')
        @yield('standalone')
    @else
        @php
            $isHomePage = request()->routeIs('home');
            $reportLinks = [
                'home.pelaporan-kerusakan' => 'Pelaporan Kerusakan',
                'home.respons-pelaporan' => 'Respons Pelaporan',
            ];
        @endphp

        <header
            class="static-header sticky top-0 z-20 border-b border-landing-divider bg-landing-page/80 backdrop-blur-md">
            <div
                class="static-shell relative flex min-h-[4.5rem] items-center justify-between gap-3 md:gap-4 lg:min-h-[5.25rem] lg:gap-6">
                <a href="{{ route('home') }}"
                    class="flex min-h-11 min-w-0 items-center gap-2 text-landing-identity sm:gap-3">
                    <img src="{{ asset('assets/landing/logo-malut.webp') }}" alt="Lambang Maluku Utara" width="36"
                        height="42" class="w-8 shrink-0 lg:w-9">
                    <span class="grid">
                        <strong class="font-landing-display text-lg leading-tight lg:text-xl">WebGIS Irigasi</strong>
                        <span class="text-[0.8125rem] font-medium text-landing-muted">Provinsi Maluku Utara</span>
                    </span>
                </a>

                <nav aria-label="Navigasi utama"
                    class="static-main-nav hidden items-center gap-8 text-sm md:flex lg:absolute lg:left-1/2 lg:-translate-x-1/2 lg:gap-10">
                    <a class="static-nav-link" href="{{ route('home') }}"
                        @if ($isHomePage) aria-current="page" @endif>Home</a>
                    <a class="static-nav-link" href="{{ route('home.peta') }}">Peta Interaktif</a>
                    <details class="static-report-menu group relative">
                        <summary class="static-nav-link cursor-pointer list-none">
                            Laporan
                            <span aria-hidden="true"
                                class="static-menu-chevron size-1.5 rotate-45 border-r border-b group-open:rotate-225"></span>
                        </summary>
                        <div
                            class="absolute top-full right-0 z-10 grid w-max min-w-52 rounded-landing-card border border-landing-divider bg-landing-panel p-2">
                            @foreach ($reportLinks as $name => $label)
                                <a class="static-nav-link rounded-lg px-3 hover:bg-landing-selected"
                                    href="{{ route($name) }}"
                                    @if (request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
                            @endforeach
                        </div>
                    </details>
                    <a class="static-nav-link" href="{{ route('home') }}#tentang">Tentang</a>
                </nav>

                <div class="flex shrink-0 items-center gap-2 pr-[3.25rem] md:pr-0">
                    @include('frontend.includes.theme-toggle')
                    <a href="{{ route('home.login') }}"
                        class="static-button static-button-primary hidden md:inline-flex">Masuk</a>
                </div>
            </div>

            <details id="landing-mobile-menu" class="static-mobile-menu group absolute inset-x-0 top-full md:hidden">
                <summary
                    class="static-button-icon static-button-outline absolute right-[var(--spacing-landing-gutter-mobile)] -top-[3.625rem] list-none">
                    <span class="sr-only group-open:hidden">Buka menu navigasi</span>
                    <span class="sr-only hidden group-open:inline">Tutup menu navigasi</span>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" class="size-[1.125rem] group-open:hidden">
                        <path d="M3 6h18M3 12h18M3 18h18" />
                    </svg>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                        stroke-linecap="round" class="hidden size-[1.125rem] group-open:block">
                        <path d="m6 6 12 12M18 6 6 18" />
                    </svg>
                </summary>

                <nav aria-label="Navigasi mobile"
                    class="max-h-[calc(100dvh-4.5625rem)] overflow-y-auto overscroll-y-contain border-b border-landing-divider bg-landing-page">
                    <div class="static-shell grid py-2">
                        <a class="static-nav-link" href="{{ route('home') }}"
                            @if ($isHomePage) aria-current="page" @endif>Home</a>
                        <a class="static-nav-link" href="{{ route('home.peta') }}">Peta Interaktif</a>
                        @foreach ($reportLinks as $name => $label)
                            <a class="static-nav-link" href="{{ route($name) }}"
                                @if (request()->routeIs($name)) aria-current="page" @endif>{{ $label }}</a>
                        @endforeach
                        <a class="static-nav-link" href="{{ route('home') }}#tentang">Tentang</a>
                        <a class="static-nav-link" href="{{ route('home.login') }}">Masuk</a>
                    </div>
                </nav>
            </details>
        </header>

        <main id="konten-utama" tabindex="-1" class="grow">
            @yield('content')
        </main>

        <footer class="border-t border-landing-divider">
            <p class="static-shell py-6 text-center text-sm text-landing-muted">
                © 2026 Dinas Pekerjaan Umum dan Penataan Ruang Provinsi Maluku Utara
            </p>
        </footer>
    @endif
</body>

</html>
