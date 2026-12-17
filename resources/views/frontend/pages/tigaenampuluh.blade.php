@extends('frontend.layouts.index')

@section('title', 'Peta 360 Irigasi Maluku Utara')

@section('description', 'Visualisasi Peta 360 Daerah Irigasi Provinsi Maluku Utara.')

@section('content')
    <section class="bg-landing-section py-landing-section-mobile lg:py-landing-section">
        <div class="static-shell grid gap-6">

            {{-- Heading --}}
            <div>
                <h1
                    class="font-landing-display text-landing-heading-mobile font-bold tracking-landing-display lg:text-[3rem]/[1.05]">
                    Peta 360 Irigasi Maluku Utara
                </h1>

                <p class="mt-3 text-landing-muted">
                    Pilih Daerah Irigasi untuk melihat visualisasi Peta 360.
                </p>
            </div>

            @if ($maps->isNotEmpty())

                {{-- Navigation Tabs --}}
                <div class="flex gap-2 overflow-x-auto border-b border-landing-control-border" role="tablist"
                    aria-label="Daftar Daerah Irigasi">
                    @foreach ($maps as $index => $map)
                        <button type="button" id="tab-{{ $map->id }}" data-tab-target="panel-{{ $map->id }}"
                            role="tab" aria-controls="panel-{{ $map->id }}"
                            aria-selected="{{ $index === 0 ? 'true' : 'false' }}"
                            class="map-tab shrink-0 px-5 py-3 text-sm font-semibold transition
                            {{ $index === 0
                                ? 'active border-b-2 border-landing-accent text-landing-accent'
                                : 'text-landing-muted hover:text-landing-accent' }}">
                            {{ $map->di }}
                        </button>
                    @endforeach
                </div>

                {{-- Peta Embed --}}
                <div class="overflow-hidden rounded-xl bg-black">

                    @foreach ($maps as $index => $map)
                        @php
                            $embedUrl = null;

                            if (!empty($map->embed)) {
                                if (
                                    preg_match(
                                        '~<iframe\b[^>]*\bsrc\s*=\s*["\']([^"\']+)["\']~i',
                                        $map->embed,
                                        $matches,
                                    )
                                ) {
                                    $embedUrl = html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                }
                            }
                        @endphp

                        <div id="panel-{{ $map->id }}" role="tabpanel" aria-labelledby="tab-{{ $map->id }}"
                            class="{{ $index === 0 ? '' : 'hidden' }}" data-map-panel>

                            @if ($embedUrl)
                                <iframe title="Peta 360 {{ $map->di }}" src="{{ $index === 0 ? $embedUrl : '' }}"
                                    data-src="{{ $embedUrl }}" width="100%" height="550" frameborder="0"
                                    scrolling="no"
                                    allow="autoplay; accelerometer; gyroscope; fullscreen; xr-spatial-tracking"
                                    allowfullscreen loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                    class="block w-full"></iframe>
                            @else
                                <div class="flex min-h-[300px] items-center justify-center text-white">
                                    Embed Peta 360 belum tersedia.
                                </div>
                            @endif

                        </div>
                    @endforeach

                </div>
            @else
                <div class="rounded-xl border border-landing-control-border p-8 text-center">
                    <p class="text-landing-muted">
                        Belum ada data Peta 360 tersedia.
                    </p>
                </div>

            @endif

        </div>
    </section>

    {{-- Navigation Tabs Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tabs = document.querySelectorAll('[data-tab-target]');
            const panels = document.querySelectorAll('[data-map-panel]');

            function activateTab(tab) {

                const targetId = tab.dataset.tabTarget;

                // Update tampilan tab.
                tabs.forEach(function(item) {

                    const active = item === tab;

                    item.setAttribute(
                        'aria-selected',
                        active ? 'true' : 'false'
                    );

                    item.classList.toggle('active', active);
                    item.classList.toggle('border-b-2', active);
                    item.classList.toggle('border-landing-accent', active);
                    item.classList.toggle('text-landing-accent', active);
                    item.classList.toggle('text-landing-muted', !active);
                });

                // Update panel peta.
                panels.forEach(function(panel) {

                    const active = panel.id === targetId;

                    panel.classList.toggle('hidden', !active);

                    if (active) {

                        const iframe = panel.querySelector('iframe');

                        // Muat iframe ketika tab pertama kali dipilih.
                        if (
                            iframe &&
                            !iframe.getAttribute('src') &&
                            iframe.dataset.src
                        ) {
                            iframe.setAttribute('src', iframe.dataset.src);
                        }
                    }
                });
            }

            // Event klik tab.
            tabs.forEach(function(tab) {

                tab.addEventListener('click', function() {
                    activateTab(tab);
                });

            });

        });
    </script>
@endsection
