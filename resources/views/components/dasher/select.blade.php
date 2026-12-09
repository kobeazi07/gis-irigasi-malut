@props(['id', 'label' => null, 'error' => null, 'disabled' => false])

@php
    $invalid = filled($error);
    $description = trim($attributes->get('aria-describedby', '').($invalid ? ' '.$id.'-error' : ''));
@endphp

<div class="dasher:min-w-0">
    @if ($label)
        <label for="{{ $id }}" class="dasher:mb-1.5 dasher:block dasher:text-dashboard-label dasher:font-semibold">{{ $label }}</label>
    @endif

    <div class="dasher:relative">
        <select
            id="{{ $id }}"
            @disabled($disabled)
            {{ $attributes->except('aria-describedby')->class([
                'dasher:h-10 dasher:w-full dasher:appearance-none dasher:rounded-control dasher:border dasher:bg-panel dasher:ps-3 dasher:pe-9 dasher:text-dashboard-label dasher:text-body dasher:focus-visible:outline-2 dasher:focus-visible:outline-primary dasher:disabled:cursor-not-allowed dasher:disabled:bg-track',
                "dasher:[&:has(option[value='']:checked)]:text-kit-color-gray-600",
                'dasher:border-kit-color-form-invalid-border-color' => $invalid,
                'dasher:border-track' => ! $invalid,
            ])->merge([
                'aria-invalid' => $invalid ? 'true' : null,
                'aria-describedby' => $description ?: null,
            ]) }}
        >{{ $slot }}</select>
        <svg class="dasher:pointer-events-none dasher:absolute dasher:end-3 dasher:top-1/2 dasher:size-3 dasher:-translate-y-1/2 dasher:text-muted" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m2 4 4 4 4-4"/>
        </svg>
    </div>

    @if ($invalid)
        <p id="{{ $id }}-error" class="dasher:mt-1 dasher:text-dashboard-small dasher:text-danger-text">{{ $error }}</p>
    @endif
</div>
