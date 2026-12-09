@props([
    'variant' => 'profile',
    'label' => null,
    'open' => false,
    'preview' => false,
    'selectedTheme' => 'light',
    'name' => null,
    'handle' => null,
    'avatar' => null,
    'items' => [],
])

@php
    $themeMenu = $variant === 'theme';
    $themes = [
        'light' => ['Light', 'M12 3v2m0 14v2m9-9h-2M5 12H3m15.36 6.36-1.42-1.42M7.06 7.06 5.64 5.64m12.72 0-1.42 1.42M7.06 16.94l-1.42 1.42M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'],
        'dark' => ['Dark', 'M20.9 13.4A9 9 0 0 1 10.6 3.1 9 9 0 1 0 20.9 13.4Z'],
        'auto' => ['Auto', 'M12 3v18m9-9a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z'],
    ];
    $row = 'dasher:flex dasher:min-h-[2.375rem] dasher:w-full dasher:items-center dasher:gap-2 dasher:rounded-control dasher:px-3 dasher:py-1.5 dasher:text-start dasher:text-dashboard-label dasher:text-muted';
@endphp

<details data-dasher-dropdown @if ($preview) data-dasher-dropdown-preview @endif @if ($open) open @endif {{ $attributes->class('dasher:relative dasher:w-fit dasher:max-w-full') }}>
    <summary @if ($label) aria-label="{{ $label }}" @endif class="dasher:flex dasher:w-fit dasher:cursor-pointer dasher:list-none dasher:items-center dasher:rounded-control dasher:text-heading dasher:hover:bg-subtle dasher:[&::-webkit-details-marker]:hidden">
        @isset($trigger)
            {{ $trigger }}
        @else
            <span class="dasher:flex dasher:min-h-10 dasher:items-center dasher:gap-2 dasher:px-3 dasher:text-dashboard-label dasher:font-semibold">
                {{ $label ?? ($themeMenu ? 'Theme' : 'Profile') }}
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="dasher:size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                </svg>
            </span>
        @endisset
    </summary>

    <div @class([
        'dasher:mt-1 dasher:rounded-section dasher:bg-panel dasher:shadow-dasher-card',
        'dasher:max-w-full' => $preview,
        'dasher:absolute dasher:end-0 dasher:top-full dasher:z-20' => ! $preview,
        'dasher:w-[min(13.5rem,calc(100vw-2rem))] dasher:p-2' => $themeMenu,
        'dasher:w-[min(17.5rem,calc(100vw-2rem))]' => ! $themeMenu,
    ])>
        @if ($themeMenu)
            @foreach ($themes as $value => [$modeLabel, $path])
                <button type="button" data-dasher-set-theme="{{ $value }}" aria-pressed="{{ $selectedTheme === $value ? 'true' : 'false' }}" class="{{ $row }} dasher:hover:bg-table-head dasher:aria-pressed:bg-table-head dasher:aria-pressed:text-heading">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-4 dasher:shrink-0">
                        <path d="{{ $path }}" />
                    </svg>
                    {{ $modeLabel }}
                </button>
            @endforeach
        @else
            @if ($name || $handle || $avatar)
                <div class="dasher:flex dasher:items-center dasher:gap-3 dasher:border-b dasher:border-divider dasher:p-4">
                    @if ($avatar)
                        <img src="{{ $avatar }}" alt="" width="40" height="40" class="dasher:size-10 dasher:shrink-0 dasher:rounded-full dasher:object-cover">
                    @endif
                    <div class="dasher:min-w-0 dasher:wrap-break-word">
                        <p class="dasher:text-lg dasher:leading-tight dasher:font-semibold dasher:text-heading">{{ $name }}</p>
                        @if ($handle)
                            <p class="dasher:mt-1 dasher:text-dashboard-small dasher:text-muted">{{ $handle }}</p>
                        @endif
                    </div>
                </div>
            @endif

            <ul class="dasher:px-3 dasher:py-3">
                @foreach ($items as $item)
                    <li>
                        <a href="{{ $item['href'] }}" class="{{ $row }} dasher:hover:bg-subtle dasher:hover:text-heading">
                            @isset($item['path'])
                                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-5 dasher:shrink-0">
                                    <path d="{{ $item['path'] }}" />
                                </svg>
                            @endisset
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>

            @isset($footer)
                <div class="dasher:border-t dasher:border-divider dasher:px-3 dasher:py-2">{{ $footer }}</div>
            @endisset
        @endif
    </div>
</details>
