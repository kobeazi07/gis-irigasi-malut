<header {{ $attributes->class('dasher:flex dasher:min-h-dashboard-topbar dasher:items-center dasher:justify-between dasher:gap-2 dasher:border-b dasher:border-divider dasher:bg-canvas dasher:px-3.5') }}>
    <div class="dasher:flex dasher:min-w-0 dasher:items-center dasher:gap-2">
        {{ $start ?? '' }}
        {{ $slot }}
    </div>

    @isset($actions)
        <div class="dasher:flex dasher:shrink-0 dasher:items-center dasher:gap-1">
            {{ $actions }}
        </div>
    @endisset
</header>
