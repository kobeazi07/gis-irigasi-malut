@props([
    'id',
    'label' => null,
    'type' => 'text',
    'size' => 'medium',
    'error' => null,
    'disabled' => false,
])

@php
    $dimensions = match ($size) {
        'small' => 'dasher:h-[1.8125rem] dasher:rounded-badge dasher:px-2 dasher:text-[0.765625rem]',
        'large' => 'dasher:h-12 dasher:rounded-section dasher:px-4 dasher:text-[1.09375rem]',
        default => 'dasher:h-10 dasher:rounded-control dasher:px-3 dasher:text-dashboard-label',
    };
    $invalid = filled($error);
    $description = trim($attributes->get('aria-describedby', '').($invalid ? ' '.$id.'-error' : ''));
@endphp

<div class="dasher:min-w-0">
    @if ($label)
        <label for="{{ $id }}" class="dasher:mb-1.5 dasher:block dasher:text-dashboard-label dasher:font-semibold">
            {{ $label }}
            @if ($attributes->get('required', false) !== false)
                <span class="dasher:text-danger-text" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="dasher:relative dasher:flex">
        @isset($leading)
            <span class="dasher:grid dasher:w-[2.625rem] dasher:shrink-0 dasher:place-items-center dasher:rounded-s-control dasher:border dasher:border-e-0 dasher:border-track dasher:text-muted">
                {{ $leading }}
            </span>
        @endisset

        <input
            id="{{ $id }}"
            type="{{ $type }}"
            @disabled($disabled)
            {{ $attributes->except('aria-describedby')->class([
                'dasher:min-w-0 dasher:flex-1 dasher:border dasher:bg-panel dasher:text-body dasher:placeholder:text-kit-color-gray-600 dasher:focus-visible:outline-2 dasher:focus-visible:outline-primary dasher:disabled:cursor-not-allowed dasher:disabled:bg-track',
                'dasher:[&[data-dasher-preview-state=focus]]:outline-2 dasher:[&[data-dasher-preview-state=focus]]:outline-primary',
                'dasher:border-kit-color-form-invalid-border-color' => $invalid,
                'dasher:border-track' => ! $invalid,
                'dasher:rounded-s-none!' => isset($leading),
                'dasher:pe-10!' => isset($trailing) || $invalid,
                $dimensions,
            ])->merge([
                'aria-invalid' => $invalid ? 'true' : null,
                'aria-describedby' => $description ?: null,
            ]) }}
        >

        @isset($trailing)
            <div class="dasher:absolute dasher:inset-y-0 dasher:end-0 dasher:flex dasher:items-center dasher:pe-1">{{ $trailing }}</div>
        @elseif ($invalid)
            <svg class="dasher:pointer-events-none dasher:absolute dasher:end-3 dasher:top-1/2 dasher:size-3 dasher:-translate-y-1/2 dasher:text-danger" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                <path d="m3 3 6 6m0-6L3 9"/>
            </svg>
        @endisset
    </div>

    @if ($invalid)
        <p id="{{ $id }}-error" class="dasher:mt-1 dasher:text-dashboard-small dasher:text-danger-text">{{ $error }}</p>
    @endif
</div>
