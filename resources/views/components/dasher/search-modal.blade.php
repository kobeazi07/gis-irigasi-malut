@props(['id', 'label' => 'Search', 'placeholder' => 'Search any word...'])

<dialog id="{{ $id }}" aria-labelledby="{{ $id }}-label" {{ $attributes->class('dasher:fixed dasher:inset-0 dasher:m-auto dasher:w-[32.5rem] dasher:max-w-[calc(100vw-2rem)] dasher:rounded-section dasher:bg-panel dasher:p-4 dasher:text-body dasher:shadow-dasher-card dasher:backdrop:bg-heading/30') }}>
    <div class="dasher:flex dasher:items-center dasher:gap-2">
        <label id="{{ $id }}-label" for="{{ $id }}-input" class="dasher:sr-only">{{ $label }}</label>
        <input id="{{ $id }}-input" type="search" placeholder="{{ $placeholder }}" autocomplete="off" autofocus data-dasher-search class="dasher:min-h-[2.375rem] dasher:min-w-0 dasher:flex-1 dasher:rounded-control dasher:bg-panel dasher:px-2 dasher:text-dashboard-label dasher:text-heading dasher:placeholder:text-muted">
        <form method="dialog">
            <x-dasher.button type="submit" variant="outline" size="small" aria-label="Close {{ $label }}">Esc</x-dasher.button>
        </form>
    </div>

    @if ($slot->isNotEmpty())
        <div class="dasher:mt-3 dasher:border-t dasher:border-divider dasher:pt-3">{{ $slot }}</div>
    @endif
</dialog>
