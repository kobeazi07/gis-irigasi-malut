@props(['label' => 'Sidebar navigation'])

<aside {{ $attributes->class('dasher:w-dashboard-sidebar dasher:max-w-full dasher:shrink-0') }}>
    {{ $brand ?? '' }}

    @isset($navigation)
        <nav aria-label="{{ $label }}">{{ $navigation }}</nav>
    @else
        {{ $slot }}
    @endisset
</aside>
