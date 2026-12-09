@props(['variant' => 'ghost'])

<x-dasher.button
    :variant="$variant"
    size="medium"
    icon-only
    :pill="$variant === 'ghost'"
    {{ $attributes }}
>{{ $slot }}</x-dasher.button>
