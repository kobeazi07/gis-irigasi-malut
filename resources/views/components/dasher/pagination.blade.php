@props(['pages', 'current' => 1, 'previous' => null, 'next' => null, 'label' => 'Pagination', 'previousLabel' => 'Previous', 'nextLabel' => 'Next'])

@php
    $links = [$previousLabel => $previous] + $pages + [$nextLabel => $next];
    $control = 'dasher:grid dasher:min-h-10 dasher:min-w-10 dasher:place-items-center dasher:rounded-control dasher:border dasher:px-3 dasher:text-dashboard-label';
@endphp

<nav aria-label="{{ $label }}" {{ $attributes }}>
    <ul class="dasher:flex dasher:flex-wrap dasher:gap-1">
        @foreach ($links as $page => $href)
            <li>
                @if ((string) $page === (string) $current)
                    <span aria-current="page" class="{{ $control }} dasher:border-primary dasher:bg-primary dasher:text-on-primary">{{ $page }}</span>
                @elseif ($href)
                    <a href="{{ $href }}" class="{{ $control }} dasher:border-divider dasher:text-muted dasher:hover:bg-subtle dasher:hover:text-heading">{{ $page }}</a>
                @else
                    <span aria-disabled="true" @class([
                        $control,
                        'dasher:border-transparent' => $loop->first,
                        'dasher:border-divider' => ! $loop->first,
                        'dasher:text-muted',
                    ])>{{ $page }}</span>
                @endif
            </li>
        @endforeach
    </ul>
</nav>
