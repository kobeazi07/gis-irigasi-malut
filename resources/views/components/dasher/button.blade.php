@props([
    'variant' => 'ghost',
    'tone' => null,
    'size' => null,
    'href' => null,
    'type' => 'button',
    'disabled' => false,
    'iconOnly' => false,
    'pill' => false,
])

@php
    $size ??= $tone !== null || $variant === 'solid' ? 'medium' : 'dashboard';
    $toned = $variant === 'solid' || ($variant === 'outline' && $tone !== null);
    [$base, $onSolid, $onOutline] = match ($tone) {
        'secondary' => ['color-secondary', 'palette-white', 'color-gray-700'],
        'success' => ['color-success', 'palette-gray-900', 'color-success-text-emphasis'],
        'info' => ['color-info', 'palette-gray-900', 'color-info-text-emphasis'],
        'warning' => ['color-warning', 'palette-black', 'color-warning-darker'],
        'danger' => ['color-danger', 'palette-gray-900', 'color-danger-text-emphasis'],
        'light' => ['palette-gray-100', 'palette-black', 'palette-gray-100'],
        'dark' => ['color-dark', 'color-body-bg', 'color-dark'],
        'white' => ['palette-white', 'palette-gray-700', 'palette-white'],
        default => ['color-primary', 'palette-gray-900', 'color-primary-text-emphasis'],
    };

    $colors = match (true) {
        $variant === 'solid' => 'dasher:border dasher:border-(--dasher-button-border) dasher:bg-(--dasher-button-fill) dasher:text-(--dasher-button-ink) dasher:enabled:hover:bg-(--dasher-button-hover) dasher:[&[data-dasher-preview-state=hover]]:bg-(--dasher-button-hover) dasher:enabled:active:bg-(--dasher-button-active) dasher:[&[data-dasher-preview-state=active]]:bg-(--dasher-button-active)',
        $toned => 'dasher:border dasher:border-(--dasher-button-border) dasher:text-(--dasher-button-ink) dasher:hover:bg-(--dasher-button-fill)/10 dasher:active:bg-(--dasher-button-fill)/20',
        $variant === 'primary' => 'dasher:bg-primary dasher:text-on-primary dasher:hover:bg-primary/90',
        $variant === 'white' => 'dasher:border dasher:border-kit-palette-gray-300 dasher:bg-kit-palette-white dasher:text-kit-palette-gray-700 dasher:hover:bg-kit-palette-gray-100',
        $variant === 'outline' => 'dasher:border dasher:border-divider dasher:bg-panel dasher:text-body dasher:hover:bg-subtle',
        default => 'dasher:text-muted dasher:hover:bg-subtle dasher:hover:text-heading',
    };

    $dimensions = match ($size) {
        'small' => $iconOnly ? 'dasher:size-[1.8125rem]' : 'dasher:min-h-[1.8125rem] dasher:px-2',
        'medium' => $iconOnly ? 'dasher:size-10' : 'dasher:min-h-10 dasher:px-3',
        'large' => $iconOnly ? 'dasher:size-12' : 'dasher:min-h-12 dasher:px-4',
        default => $iconOnly ? 'dasher:size-11' : 'dasher:min-h-11 dasher:px-3',
    };

    $button = $attributes->class([
        'dasher:inline-flex dasher:shrink-0 dasher:items-center dasher:justify-center dasher:gap-2 dasher:focus-visible:outline-2 dasher:focus-visible:outline-offset-2 dasher:focus-visible:outline-primary dasher:disabled:cursor-not-allowed',
        'dasher:[&[data-dasher-preview-state=focus]]:outline-2 dasher:[&[data-dasher-preview-state=focus]]:outline-offset-2 dasher:[&[data-dasher-preview-state=focus]]:outline-primary' => $toned,
        'dasher:rounded-full' => $pill,
        'dasher:rounded-control' => ! $pill,
        'dasher:text-[0.765625rem]' => $size === 'small',
        'dasher:text-[1.09375rem]' => $size === 'large',
        'dasher:text-dashboard-label' => ! in_array($size, ['small', 'large'], true),
        'dasher:font-bold dasher:disabled:opacity-65' => $toned,
        'dasher:font-semibold dasher:disabled:opacity-60' => ! $toned,
        $dimensions,
        $colors,
    ]);

    if ($toned) {
        $border = $variant === 'solid' && $tone === 'white' ? 'palette-gray-300' : $base;
        $ink = $variant === 'solid' ? $onSolid : $onOutline;
        $button = $button->style([
            "--dasher-button-fill:var(--dasher-kit-{$base})",
            "--dasher-button-border:var(--dasher-kit-{$border})",
            "--dasher-button-ink:var(--dasher-kit-{$ink})",
            '--dasher-button-hover:color-mix(in srgb, var(--dasher-button-fill) 95%, black)',
            '--dasher-button-active:color-mix(in srgb, var(--dasher-button-fill) 90%, black)',
        ]);
    }
@endphp

@if ($href && ! $disabled)
    <a href="{{ $href }}" {{ $button }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $button }}>{{ $slot }}</button>
@endif
