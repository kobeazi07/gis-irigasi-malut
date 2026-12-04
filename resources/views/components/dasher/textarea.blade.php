@props(['id', 'label' => null, 'error' => null, 'disabled' => false])

@php
    $invalid = filled($error);
    $description = trim($attributes->get('aria-describedby', '').($invalid ? ' '.$id.'-error' : ''));
@endphp

<div class="dasher:min-w-0">
    @if ($label)
        <label for="{{ $id }}" class="dasher:mb-1.5 dasher:block dasher:text-dashboard-label dasher:font-semibold">{{ $label }}</label>
    @endif

    <textarea
        id="{{ $id }}"
        @disabled($disabled)
        {{ $attributes->except('aria-describedby')->class([
            'dasher:block dasher:min-h-21 dasher:w-full dasher:resize-y dasher:rounded-control dasher:border dasher:bg-panel dasher:px-3 dasher:py-2 dasher:text-dashboard-label dasher:text-body dasher:placeholder:text-kit-color-gray-600 dasher:focus-visible:outline-2 dasher:focus-visible:outline-primary dasher:disabled:cursor-not-allowed dasher:disabled:bg-track',
            'dasher:border-kit-color-form-invalid-border-color' => $invalid,
            'dasher:border-track' => ! $invalid,
        ])->merge([
            'aria-invalid' => $invalid ? 'true' : null,
            'aria-describedby' => $description ?: null,
        ]) }}
    >{{ $slot }}</textarea>

    @if ($invalid)
        <p id="{{ $id }}-error" class="dasher:mt-1 dasher:text-dashboard-small dasher:text-danger-text">{{ $error }}</p>
    @endif
</div>
