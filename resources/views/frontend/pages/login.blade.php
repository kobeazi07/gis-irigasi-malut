@extends('frontend.layouts.index')

@section('title', 'Masuk')
@section('description', 'Halaman masuk WebGIS Irigasi Provinsi Maluku Utara.')

@section('standalone')
    @php($credit = '© 2026 Dinas Pekerjaan Umum dan Penataan Ruang Provinsi Maluku Utara')

    <main id="konten-utama" tabindex="-1" class="grid min-h-svh grow lg:grid-cols-[32.222%_minmax(0,1fr)]">
        <aside
            class="relative isolate hidden flex-col justify-between gap-12 bg-landing-cta px-8 py-10 text-landing-cta-heading lg:flex xl:px-[2.625rem]">
            <img src="{{ asset('assets/landing/saluran-irigasi.webp') }}" alt="" width="1536" height="1024"
                class="absolute inset-0 -z-20 size-full object-cover">
            <div aria-hidden="true"
                class="absolute inset-0 -z-10 bg-linear-to-b from-[#102b26bd] via-[#102b2660] to-[#102b26ef]"></div>

            <a href="{{ route('home') }}" class="flex min-h-11 w-fit items-center gap-3.5">
                <img src="{{ asset('assets/landing/logo-malut.webp') }}" alt="" width="32" height="40"
                    class="h-10 w-8 object-contain">
                <span class="grid">
                    <strong class="font-landing-display text-xl leading-6">WebGIS Irigasi</strong>
                    <span class="text-[0.8125rem] text-landing-cta-text">Provinsi Maluku Utara</span>
                </span>
            </a>

            <div>
                <p class="font-landing-display text-[2.125rem] leading-[2.3125rem] font-bold tracking-tight">Data
                    irigasi<br>Maluku Utara</p>
                <p class="mt-4 max-w-xs text-[0.9375rem] leading-[1.4375rem] text-landing-cta-text">
                    Peta jaringan irigasi, data bangunan, dan pemantauan laporan kerusakan.
                </p>
                <p class="mt-8 text-xs text-landing-cta-text">{{ $credit }}</p>
            </div>
        </aside>

        <section aria-labelledby="login-heading"
            class="relative flex min-w-0 flex-col justify-center px-6 pt-20 pb-6 lg:px-10 lg:py-16">
            <div class="absolute top-5 right-6 lg:top-10 lg:right-12">
                @include('frontend.includes.theme-toggle')
            </div>

            <div class="mx-auto my-auto w-full max-w-[23rem]">
                <a href="{{ route('home') }}"
                    class="mx-auto mb-8 flex min-h-11 w-fit items-center gap-3.5 text-landing-identity lg:hidden">
                    <img src="{{ asset('assets/landing/logo-malut.webp') }}" alt="" width="32" height="40"
                        class="h-10 w-8 object-contain">
                    <span class="grid">
                        <strong class="font-landing-display text-xl leading-6">WebGIS Irigasi</strong>
                        <span class="text-[0.8125rem] text-landing-muted">Provinsi Maluku Utara</span>
                    </span>
                </a>

                <div class="text-center lg:text-left">
                    <h1 id="login-heading" class="font-landing-display text-xl leading-[1.625rem] font-bold">Masuk ke WebGIS
                    </h1>
                    <p class="mt-2 text-[0.8125rem] leading-5 text-landing-muted">Gunakan username dan kata sandi akun Anda.</p>
                </div>

                <form method="post" action="{{ route('home.login.store') }}" class="mt-7 text-sm">
                    @csrf
                    @php($previousUsername = old('username'))

                    <label for="login-username" class="block font-semibold">Username</label>
                    <input id="login-username" name="username" type="text" value="{{ is_string($previousUsername) ? $previousUsername : '' }}"
                        placeholder="Masukkan username" autocomplete="username" autocapitalize="none" spellcheck="false"
                        maxlength="64" required
                        @error('username') aria-invalid="true" aria-describedby="login-username-error" @enderror
                        class="static-field-control mt-1.5 min-h-12 px-3.5">
                    @error('username')
                        <p id="login-username-error" role="alert" class="mt-1.5 text-landing-muted">{{ $message }}</p>
                    @enderror

                    <label for="login-password" class="mt-4 block font-semibold">Kata sandi</label>
                    <div class="relative mt-1.5">
                        <input id="login-password" name="password" type="password" placeholder="Masukkan kata sandi"
                            autocomplete="current-password" required
                            @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror
                            class="static-field-control min-h-12 px-3.5 pr-12">
                        <button id="login-password-toggle" type="button" aria-label="Tampilkan kata sandi"
                            aria-pressed="false" aria-controls="login-password" hidden
                            class="static-button-icon group absolute top-1/2 right-0.5 -translate-y-1/2 text-landing-muted hover:bg-landing-selected hover:text-landing-accent">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="size-[1.125rem]">
                                <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6-10-6-10-6Z" />
                                <circle cx="12" cy="12" r="2.75" />
                                <path d="m3 3 18 18" class="hidden group-aria-pressed:block" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p id="login-password-error" role="alert" class="mt-1.5 text-landing-muted">{{ $message }}</p>
                    @enderror

                    <div class="mt-2 flex flex-wrap items-center justify-between gap-x-4">
                        <label class="flex min-h-11 cursor-pointer items-center gap-2 text-landing-muted">
                            <input type="checkbox" name="remember" value="1" @checked(old('remember') === '1')
                                class="size-4 shrink-0 accent-landing-primary">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="static-button static-button-primary mt-1 w-full">Masuk</button>
                </form>

                <a href="{{ route('home') }}" class="static-button-text mx-auto mt-3 flex w-fit">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round" class="size-4">
                        <path d="M20 12H4m7-7-7 7 7 7" />
                    </svg>
                    Kembali ke beranda
                </a>
            </div>

            <footer class="mt-8 text-center text-xs text-landing-muted lg:hidden">{{ $credit }}</footer>
        </section>
    </main>

    <script>
        (() => {
            const password = document.getElementById('login-password');
            const toggle = document.getElementById('login-password-toggle');

            toggle.addEventListener('click', () => {
                const isVisible = password.type === 'password';
                password.type = isVisible ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', String(isVisible));
                toggle.setAttribute('aria-label', isVisible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });

            toggle.hidden = false;
        })();
    </script>
@endsection
