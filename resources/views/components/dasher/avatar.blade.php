@props(['size' => 'md', 'src' => null, 'name' => null, 'initials' => null])

@php
    $dimensions = match ($size) {
        'xs' => 'dasher:size-(--dasher-kit-size-avatar-xs)',
        'sm' => 'dasher:size-(--dasher-kit-size-avatar-sm)',
        'lg' => 'dasher:size-(--dasher-kit-size-avatar-lg)',
        'xl' => 'dasher:size-(--dasher-kit-size-avatar-xl)',
        'xxl' => 'dasher:size-(--dasher-kit-size-avatar-xxl)',
        default => 'dasher:size-(--dasher-kit-size-avatar-md)',
    };
    $avatar = $attributes->class(['dasher:shrink-0 dasher:rounded-full', $dimensions]);
@endphp

@if ($src)
    <img src="{{ $src }}" alt="{{ $name ?? '' }}" {{ $avatar->class('dasher:object-cover') }}>
@else
    <span
        {{ $avatar->class('dasher:inline-grid dasher:place-items-center dasher:bg-primary dasher:text-dashboard-label dasher:text-on-primary') }}
        @if ($name)
            role="img" aria-label="{{ $name }}"
        @else
            aria-hidden="true"
        @endif
    >{{ $initials ?? $slot }}</span>
@endif
