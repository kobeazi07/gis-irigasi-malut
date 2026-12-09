@props(['name' => 'code', 'length' => 4, 'label' => 'One-time code', 'disabled' => false])

<div
    role="group"
    aria-label="{{ $label }}"
    data-dasher-otp
    {{ $attributes->class('dasher:flex dasher:gap-2 dasher:sm:gap-3') }}
>
    @for ($index = 0; $index < $length; $index++)
        <input
            type="text"
            name="{{ $name }}[]"
            inputmode="numeric"
            pattern="[0-9]"
            maxlength="1"
            autocomplete="{{ $index === 0 ? 'one-time-code' : 'off' }}"
            aria-label="Digit {{ $index + 1 }}"
            data-dasher-otp-digit
            @disabled($disabled)
            class="dasher:h-16 dasher:min-w-0 dasher:max-w-16 dasher:flex-1 dasher:basis-0 dasher:rounded-control dasher:border dasher:border-track dasher:bg-panel dasher:text-center dasher:text-lg dasher:text-body dasher:focus-visible:outline-2 dasher:focus-visible:outline-primary dasher:disabled:cursor-not-allowed dasher:disabled:bg-track"
        >
    @endfor
</div>
