@props(['value', 'tone' => 'success', 'label' => null, 'size' => 'asset'])

@php
    $percentage = max(0, min(100, (float) $value));
    $barColor = match ($tone) {
        'primary' => 'dasher:bg-primary',
        'warning' => 'dasher:bg-warning',
        'danger' => 'dasher:bg-danger',
        'info' => 'dasher:bg-info',
        default => 'dasher:bg-success',
    };
@endphp

<div
    {{ $attributes->class([
        'dasher:overflow-hidden dasher:rounded-full dasher:bg-track',
        'dasher:h-[9px]' => $size === 'asset',
        'dasher:h-3.5' => $size === 'coverage',
        'dasher:h-4' => $size === 'medium',
    ]) }}
    @if ($label)
        role="progressbar" aria-label="{{ $label }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $percentage }}"
    @else
        aria-hidden="true"
    @endif
>
    <div @class(['dasher:h-full dasher:rounded-full', $barColor]) style="width: {{ $percentage }}%"></div>
</div>
