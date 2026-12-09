@props(['caption', 'variant' => 'default', 'tableId' => null])

@php
    $tableWidth = match ($variant) {
        'orders' => 'dasher:min-w-[38rem]',
        'products' => 'dasher:min-w-[35rem]',
        'survey' => 'dasher:min-w-0',
        default => 'dasher:min-w-[36.5rem]',
    };
@endphp

<section {{ $attributes->class(['dasher:min-w-0 dasher:overflow-hidden dasher:rounded-dasher-card dasher:bg-panel dasher:shadow-dasher-card']) }}>
    <header class="dasher:flex dasher:items-center dasher:justify-between dasher:gap-2 dasher:px-5 dasher:py-[1.09375rem]">
        <h2 class="dasher:text-base dasher:font-semibold dasher:text-heading">{{ $caption }}</h2>
        {{ $headerMeta ?? '' }}
    </header>
    {{ $controls ?? '' }}
    <div class="dashboard-table-scroll dasher:overflow-x-auto dasher:focus-visible:-outline-offset-2" role="region" aria-label="{{ $caption }}" tabindex="0">
        <table @if ($tableId) id="{{ $tableId }}" @endif @class(['dasher:w-full dasher:border-collapse dasher:text-left dasher:text-dashboard-label', $tableWidth])>
            <caption class="dasher:sr-only">{{ $caption }}</caption>
            <thead class="dasher:bg-table-head dasher:text-muted dasher:[&_th]:h-[2.875rem] dasher:[&_th]:px-4 dasher:[&_th]:font-medium">
                {{ $head }}
            </thead>
            <tbody class="dasher:[&_td]:h-[3.375rem] dasher:[&_td]:border-b dasher:[&_td]:border-divider dasher:[&_td]:px-4">
                {{ $slot }}
            </tbody>
        </table>
    </div>
</section>
