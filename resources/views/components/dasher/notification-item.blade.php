@props(['message', 'time', 'datetime' => null, 'avatar' => null, 'unread' => false])

<li {{ $attributes->class('dasher:flex dasher:items-start dasher:gap-4 dasher:border-b dasher:border-divider dasher:px-5 dasher:py-5') }}>
    @if ($avatar)
        <img src="{{ $avatar }}" alt="" width="40" height="40" class="dasher:size-10 dasher:shrink-0 dasher:rounded-full dasher:object-cover">
    @endif

    <div class="dasher:min-w-0 dasher:flex-1 dasher:space-y-1">
        <p class="dasher:text-dashboard-label dasher:text-heading">{{ $message }}</p>
        @if ($datetime)
            <time datetime="{{ $datetime }}" class="dasher:block dasher:text-dashboard-small dasher:text-muted">{{ $time }}</time>
        @else
            <p class="dasher:text-dashboard-small dasher:text-muted">{{ $time }}</p>
        @endif
    </div>

    @if ($unread)
        <span data-dasher-unread class="dasher:mt-2 dasher:size-2 dasher:shrink-0 dasher:rounded-full dasher:bg-info">
            <span class="dasher:sr-only">Unread</span>
        </span>
    @endif
</li>
