@props(['tone' => 'secondary', 'compact' => false, 'variant' => null])

@php
    $colors = match ($variant) {
        'solid' => match ($tone) {
            'primary' => 'dasher:bg-primary dasher:text-on-primary',
            'success' => 'dasher:bg-success dasher:text-on-primary',
            'warning' => 'dasher:bg-warning dasher:text-kit-palette-black',
            'info' => 'dasher:bg-info dasher:text-on-primary',
            'danger' => 'dasher:bg-danger dasher:text-on-primary',
            default => 'dasher:bg-kit-color-secondary dasher:text-kit-palette-white',
        },
        default => match ($tone) {
            'primary' => 'dasher:bg-primary-subtle dasher:text-primary-text',
            'success' => $variant === 'subtle'
                ? 'dasher:bg-success-subtle dasher:text-kit-color-success-text-emphasis'
                : 'dasher:bg-success-subtle dasher:text-success-text',
            'warning' => 'dasher:bg-warning-subtle dasher:text-warning-text',
            'info' => 'dasher:bg-info-subtle dasher:text-info-text',
            'danger' => 'dasher:bg-danger-subtle dasher:text-danger-text',
            default => 'dasher:bg-secondary-subtle dasher:text-secondary-text',
        },
    };
@endphp

<span {{ $attributes->class([
    'dasher:inline-flex dasher:w-fit dasher:max-w-full dasher:items-center dasher:rounded-badge',
    'dasher:min-h-6 dasher:py-1 dasher:text-dashboard-small dasher:font-semibold' => $variant === null,
    'dasher:min-h-[1.3125rem] dasher:py-0.5 dasher:text-[0.765625rem]/[1.0625rem] dasher:font-bold' => $variant !== null,
    'dasher:px-1.5' => $compact,
    'dasher:px-2' => ! $compact,
    $colors,
]) }}>{{ $slot }}</span>
