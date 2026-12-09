@props(['checked' => false, 'disabled' => false])

<label @class(['dasher:inline-flex dasher:min-h-6 dasher:items-center dasher:gap-[7px] dasher:text-dashboard-label dasher:text-body', 'dasher:opacity-50' => $disabled])>
    <span class="dasher:relative dasher:flex dasher:shrink-0">
        <input
            type="checkbox"
            role="switch"
            @checked($checked)
            @disabled($disabled)
            {{ $attributes->class('dasher:peer dasher:h-[1.05rem] dasher:w-7 dasher:appearance-none dasher:rounded-full dasher:border dasher:border-track dasher:bg-panel dasher:checked:border-primary dasher:checked:bg-primary dasher:focus-visible:outline-2 dasher:focus-visible:outline-offset-2 dasher:focus-visible:outline-primary dasher:forced-colors:appearance-auto') }}
        >
        <span class="dasher:pointer-events-none dasher:absolute dasher:start-[3px] dasher:top-1/2 dasher:size-[0.6875rem] dasher:-translate-y-1/2 dasher:rounded-full dasher:bg-kit-palette-gray-500 dasher:peer-checked:start-[0.875rem] dasher:peer-checked:bg-on-primary dasher:forced-colors:hidden" aria-hidden="true"></span>
    </span>
    {{ $slot }}
</label>
