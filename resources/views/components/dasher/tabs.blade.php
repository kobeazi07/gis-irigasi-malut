@props(['id', 'tabs', 'variant' => 'pills', 'label' => 'Tabs', 'selected' => null, 'panelClass' => null])

@php
    $selected = $selected !== null && array_key_exists($selected, $tabs) ? $selected : array_key_first($tabs);
    $appearance = match ($variant) {
        'bordered' => 'dasher:-mb-px dasher:rounded-t-control dasher:border dasher:border-transparent dasher:text-primary-text dasher:aria-selected:border-divider dasher:aria-selected:border-b-panel dasher:aria-selected:bg-panel dasher:aria-selected:text-heading',
        'line' => 'dasher:border-b-2 dasher:border-transparent dasher:text-primary-text dasher:aria-selected:border-primary',
        default => 'dasher:-mb-px dasher:border-b dasher:border-transparent dasher:text-muted dasher:aria-selected:border-primary dasher:aria-selected:text-primary-text',
    };
@endphp

<div data-dasher-tabs {{ $attributes }}>
    <div role="tablist" aria-label="{{ $label }}" @class([
        'dasher:flex dasher:flex-wrap',
        'dasher:border-b dasher:border-divider' => $variant !== 'line',
    ])>
        @foreach ($tabs as $key => $tab)
            <button
                type="button"
                id="{{ $id }}-tab-{{ $key }}"
                role="tab"
                aria-controls="{{ $id }}-panel-{{ $key }}"
                aria-selected="{{ $key === $selected ? 'true' : 'false' }}"
                tabindex="{{ $key === $selected ? '0' : '-1' }}"
                class="dasher:min-h-[2.375rem] dasher:px-3 dasher:text-dashboard-label dasher:hover:bg-subtle dasher:sm:px-4 {{ $appearance }}"
            >{{ $tab }}</button>
        @endforeach
    </div>

    @foreach ($tabs as $key => $tab)
        <div
            id="{{ $id }}-panel-{{ $key }}"
            role="tabpanel"
            aria-labelledby="{{ $id }}-tab-{{ $key }}"
            tabindex="0"
            @if ($key !== $selected) hidden @endif
            @if ($panelClass) class="{{ $panelClass }}" @endif
        >{{ ${'panel'.ucfirst($key)} ?? '' }}</div>
    @endforeach
</div>
