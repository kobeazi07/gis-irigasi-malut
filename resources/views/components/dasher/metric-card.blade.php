@props(['label', 'value', 'unit' => null, 'variant' => 'orders', 'change' => null, 'direction' => 'up'])

@php
    /*
    |--------------------------------------------------------------------------
    | ICON BACKGROUND & COLOR
    |--------------------------------------------------------------------------
    */

    $iconStyle = match ($variant) {
        'revenue' => 'dasher:bg-metric-revenue-background dasher:text-metric-revenue-icon',

        'conversion' => 'dasher:bg-metric-conversion-background dasher:text-metric-conversion-icon',

        'functional' => 'dasher:bg-metric-conversion-background dasher:text-metric-conversion-icon',

        'padi' => 'dasher:bg-metric-revenue-background dasher:text-metric-revenue-icon',

        'growth' => 'dasher:bg-metric-conversion-background dasher:text-metric-conversion-icon',

        'calculator' => 'dasher:bg-metric-orders-background dasher:text-metric-orders-icon',

        default => 'dasher:bg-metric-orders-background dasher:text-metric-orders-icon',
    };

    /*
    |--------------------------------------------------------------------------
    | CHANGE TEXT COLOR
    |--------------------------------------------------------------------------
    */

    $changeStyle = match ($variant) {
        'revenue' => 'dasher:text-warning-text',
        'conversion' => 'dasher:text-danger-text',
        default => 'dasher:text-success-text',
    };
@endphp

<div
    {{ $attributes->class([
        'dasher:flex dasher:min-h-[9.03125rem] dasher:min-w-0 dasher:flex-col dasher:justify-between dasher:gap-3 dasher:rounded-dasher-card dasher:bg-panel dasher:p-5 dasher:shadow-dasher-card',
    ]) }}>

    {{-- HEADER: ICON & LABEL --}}
    <div class="dasher:flex dasher:items-center dasher:gap-3">

        <span @class([
            'dasher:grid dasher:size-12 dasher:shrink-0 dasher:place-items-center dasher:rounded-full',
            $iconStyle,
        ])>

            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                stroke-linecap="round" stroke-linejoin="round" class="dasher:size-6">

                @switch($variant)
                    {{-- ======================================
                         LUAS BAKU: IKON PADI
                    ======================================= --}}
                    @case('padi')
                        <path d="M12 21V4" />

                        <path d="M12 9C8 9 6 6 6 3c4 0 6 2 6 6Z" />

                        <path d="M12 13c4 0 6-3 6-6-4 0-6 2-6 6Z" />

                        <path d="M12 17c-3 0-5-2-5-5 3 0 5 2 5 5Z" />

                        <path d="M12 21c-2-2-4-3-6-3" />
                    @break

                    {{-- ======================================
                         LUAS POTENSIAL: IKON GROWTH
                    ======================================= --}}
                    @case('growth')
                        <path d="M3 20h18" />

                        <path d="M5 16l5-5 4 3 7-8" />

                        <path d="M15 6h6v6" />

                        <path d="M5 20V16" />
                    @break

                    {{-- ======================================
                         LUAS FUNGSIONAL: IKON LAMA
                    ======================================= --}}
                    @case('functional')
                        <path
                            d="M12 2.5a1.5 1.5 0 0 1 1.45 1.12l.25.9a7.8 7.8 0 0 1 1.55.9l.88-.35a1.5 1.5 0 0 1 1.82.65l.8 1.38a1.5 1.5 0 0 1-.37 1.9l-.68.62a7.8 7.8 0 0 1 0 1.8l.68.62a1.5 1.5 0 0 1 .37 1.9l-.8 1.38a1.5 1.5 0 0 1-1.82.65l-.88-.35a7.8 7.8 0 0 1-1.55.9l-.25.9a1.5 1.5 0 0 1-1.45 1.12h-1.6a1.5 1.5 0 0 1-1.45-1.12l-.25-.9a7.8 7.8 0 0 1-1.55-.9l-.88.35a1.5 1.5 0 0 1-1.82-.65l-.8-1.38a1.5 1.5 0 0 1 .37-1.9l.68-.62a7.8 7.8 0 0 1 0-1.8l-.68-.62a1.5 1.5 0 0 1-.37-1.9l.8-1.38a1.5 1.5 0 0 1 1.82-.65l.88.35a7.8 7.8 0 0 1 1.55-.9l.25-.9A1.5 1.5 0 0 1 10.4 2.5H12Z" />
                        <circle cx="11.2" cy="10.4" r="2.5" />
                    @break

                    {{-- ======================================
                         JUMLAH DAERAH IRIGASI: CALCULATOR
                    ======================================= --}}
                    @case('calculator')
                        <rect x="5" y="2" width="14" height="20" rx="2" />

                        <rect x="8" y="5" width="8" height="4" rx="1" />

                        <path d="M8 13h2" />

                        <path d="M14 13h2" />

                        <path d="M8 17h2" />

                        <path d="M14 17h2" />
                    @break

                    {{-- ======================================
                         REVENUE: IKON LAMA
                    ======================================= --}}
                    @case('revenue')
                        <circle cx="12" cy="12" r="9" />

                        <path d="M14.5 8h-3.75a1.75 1.75 0 0 0 0 3.5h2.5a1.75 1.75 0 0 1 0 3.5H9.5M12 6.5v10" />
                    @break

                    {{-- ======================================
                         CONVERSION: IKON LAMA
                    ======================================= --}}
                    @case('conversion')
                        <circle cx="12" cy="12" r="9" />

                        <circle cx="12" cy="10" r="2.5" />

                        <path d="M7.5 17v-.5a2.5 2.5 0 0 1 2.5-2.5h4a2.5 2.5 0 0 1 2.5 2.5v.5" />
                    @break

                    {{-- ======================================
                         DEFAULT
                    ======================================= --}}

                    @default
                        <path d="M3 4h2l2.1 10.5a2 2 0 0 0 2 1.5h8.5m-11-9h13l-1.4 5H7.6" />

                        <circle cx="9" cy="19" r="1.5" />

                        <circle cx="17" cy="19" r="1.5" />
                    @break
                @endswitch

            </svg>

        </span>

        <p class="dasher:min-w-0 dasher:text-dashboard-label">
            {{ $label }}
        </p>

    </div>

    {{-- VALUE & UNIT --}}
    <div class="dasher:flex dasher:min-w-0 dasher:items-center dasher:justify-between dasher:gap-2">

        <p class="dasher:text-dashboard-metric dasher:font-bold dasher:tabular-nums">
            {{ $value }}
        </p>

        @if ($unit)
            <p class="dasher:text-right dasher:text-dashboard-small dasher:text-muted">
                {{ $unit }}
            </p>
        @endif

        {{-- CHANGE INDICATOR --}}
        @if ($change !== null)

            <p @class([
                'dasher:ml-auto dasher:flex dasher:items-center dasher:gap-1 dasher:text-dashboard-small',
                $changeStyle,
            ])>

                <span class="dasher:sr-only">
                    {{ $direction === 'down' ? 'Decreased by' : 'Increased by' }}
                </span>

                {{ $change }}

                <svg aria-hidden="true" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"
                    stroke-linecap="round" stroke-linejoin="round" class="dasher:size-3">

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
