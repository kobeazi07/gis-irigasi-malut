@props(['label', 'value', 'unit' => null, 'variant' => 'orders', 'change' => null, 'direction' => 'up'])

@php
    $iconStyle = match ($variant) {
        'revenue' => 'dasher:bg-metric-revenue-background dasher:text-metric-revenue-icon',
        'conversion' => 'dasher:bg-metric-conversion-background dasher:text-metric-conversion-icon',
        default => 'dasher:bg-metric-orders-background dasher:text-metric-orders-icon',
    };
    $changeStyle = match ($variant) {
        'revenue' => 'dasher:text-warning-text',
        'conversion' => 'dasher:text-danger-text',
        default => 'dasher:text-success-text',
    };
@endphp

<div {{ $attributes->class(['dasher:flex dasher:min-h-[9.03125rem] dasher:min-w-0 dasher:flex-col dasher:justify-between dasher:gap-3 dasher:rounded-dasher-card dasher:bg-panel dasher:p-5 dasher:shadow-dasher-card']) }}>
    <div class="dasher:flex dasher:items-center dasher:gap-3">
        <span @class(['dasher:grid dasher:size-12 dasher:shrink-0 dasher:place-items-center dasher:rounded-full', $iconStyle])>
            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-6">
                @switch($variant)
                    @case('revenue')
                        <circle cx="12" cy="12" r="9" />
                        <path d="M14.5 8h-3.75a1.75 1.75 0 0 0 0 3.5h2.5a1.75 1.75 0 0 1 0 3.5H9.5M12 6.5v10" />
                        @break
                    @case('conversion')
                        <circle cx="12" cy="12" r="9" />
                        <circle cx="12" cy="10" r="2.5" />
                        <path d="M7.5 17v-.5a2.5 2.5 0 0 1 2.5-2.5h4a2.5 2.5 0 0 1 2.5 2.5v.5" />
                        @break
                    @default
                        <path d="M3 4h2l2.1 10.5a2 2 0 0 0 2 1.5h8.5m-11-9h13l-1.4 5H7.6" />
                        <circle cx="9" cy="19" r="1.5" />
                        <circle cx="17" cy="19" r="1.5" />
                @endswitch
            </svg>
        </span>
        <p class="dasher:min-w-0 dasher:text-dashboard-label">{{ $label }}</p>
    </div>
    <div class="dasher:flex dasher:min-w-0 dasher:items-center dasher:justify-between dasher:gap-2">
        <p class="dasher:text-dashboard-metric dasher:font-bold dasher:tabular-nums">{{ $value }}</p>
        @if ($unit)
            <p class="dasher:text-right dasher:text-dashboard-small dasher:text-muted">{{ $unit }}</p>
        @endif
        @if ($change !== null)
            <p @class(['dasher:ml-auto dasher:flex dasher:items-center dasher:gap-1 dasher:text-dashboard-small', $changeStyle])>
                <span class="dasher:sr-only">{{ $direction === 'down' ? 'Decreased by' : 'Increased by' }}</span>
                {{ $change }}
                <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="dasher:size-3">
                    @if ($direction === 'down')
                        <path d="m2 5 4 4 3-3 5 5m-4 0h4V7" />
                    @else
                        <path d="m2 11 4-4 3 3 5-5m-4 0h4v4" />
                    @endif
                </svg>
            </p>
        @endif
    </div>
</div>
