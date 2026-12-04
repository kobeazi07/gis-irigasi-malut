@props(['title' => null])

<section {{ $attributes->class(['dasher:min-w-0 dasher:overflow-hidden dasher:rounded-section dasher:border dasher:border-divider dasher:bg-panel']) }}>
    @if ($title)
        <header class="dasher:flex dasher:items-center dasher:justify-between dasher:gap-3 dasher:border-b dasher:border-divider dasher:bg-subtle dasher:px-4 dasher:py-3.5 dasher:md:px-5">
            <h2 class="dasher:text-base dasher:font-bold dasher:text-heading">{{ $title }}</h2>
            {{ $actions ?? '' }}
        </header>
    @endif
    <div class="dasher:p-4 dasher:md:p-5">
        {{ $slot }}
    </div>
</section>
