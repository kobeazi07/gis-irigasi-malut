@props(['title', 'slides'])

<section {{ $attributes->class(['dasher:min-w-0 dasher:rounded-dasher-card dasher:bg-panel dasher:p-5 dasher:shadow-dasher-card']) }} data-dasher-carousel aria-label="{{ $title }}" aria-roledescription="carousel">
    <header class="dasher:mb-4 dasher:flex dasher:items-center dasher:justify-between dasher:gap-3">
        <h3 class="dasher:text-lg dasher:font-semibold dasher:text-heading">{{ $title }}</h3>
        @if (count($slides) > 1)
            <div class="dasher:flex dasher:gap-1">
                <button type="button" aria-label="Previous idea" data-dasher-carousel-step="-1" class="dasher:grid dasher:size-8 dasher:place-items-center dasher:rounded-full dasher:bg-track dasher:text-heading dasher:hover:bg-subtle">
                    <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-4">
                        <path d="m10 4-4 4 4 4" />
                    </svg>
                </button>
                <button type="button" aria-label="Next idea" data-dasher-carousel-step="1" class="dasher:grid dasher:size-8 dasher:place-items-center dasher:rounded-full dasher:bg-track dasher:text-heading dasher:hover:bg-subtle">
                    <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-4">
                        <path d="m6 4 4 4-4 4" />
                    </svg>
                </button>
            </div>
        @endif
    </header>
    <div aria-live="polite">
        @foreach ($slides as $slide)
            <div data-dasher-slide role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" @if (! $loop->first) hidden @endif>
                <h4 class="dasher:text-[1.3125rem]/tight dasher:font-semibold dasher:text-heading">{{ $slide['title'] }}</h4>
                <p class="dasher:mt-2 dasher:text-dashboard-label">{{ $slide['description'] }}</p>
                @isset($slide['href'])
                    <a href="{{ $slide['href'] }}" class="dasher:mt-4 dasher:inline-flex dasher:min-h-8 dasher:items-center dasher:rounded-control dasher:border dasher:border-divider dasher:px-2 dasher:text-dashboard-small dasher:font-semibold dasher:text-heading dasher:hover:bg-subtle">{{ $slide['action'] }}</a>
                @endisset
            </div>
        @endforeach
    </div>
</section>
