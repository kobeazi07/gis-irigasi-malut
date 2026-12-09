@props(['label', 'href' => null, 'active' => false])

@php
    $item = $attributes->class([
        'dasher:flex dasher:min-h-11 dasher:items-center dasher:gap-2.5 dasher:rounded-control dasher:px-3 dasher:py-2.5 dasher:text-dashboard-label',
        'dasher:bg-primary-subtle dasher:font-semibold dasher:text-primary-text' => $active,
        'dasher:text-muted' => ! $active,
        'dasher:hover:bg-subtle dasher:hover:text-heading' => $href && ! $active,
    ]);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $item }} @if ($active) aria-current="page" @endif>
        {{ $slot }}<span class="dashboard-sidebar-label">{{ $label }}</span>
    </a>
@else
    <span {{ $item }}>
        {{ $slot }}<span class="dashboard-sidebar-label">{{ $label }}</span>
    </span>
@endif
