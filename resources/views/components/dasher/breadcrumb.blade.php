@props(['items', 'label' => 'Breadcrumb'])

<nav aria-label="{{ $label }}" {{ $attributes }}>
    <ol class="dasher:flex dasher:flex-wrap dasher:items-center dasher:gap-x-2 dasher:text-dashboard-label">
        @foreach ($items as $item)
            <li class="dasher:flex dasher:items-center dasher:gap-2">
                @unless ($loop->first)
                    <span aria-hidden="true" class="dasher:text-muted">/</span>
                @endunless
                @if ($loop->last)
                    <span aria-current="page" class="dasher:text-muted">{{ $item['label'] }}</span>
                @elseif (isset($item['href']))
                    <a href="{{ $item['href'] }}" class="dasher:rounded-sm dasher:text-heading dasher:hover:underline">{{ $item['label'] }}</a>
                @else
                    <span>{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
