@props(['checked' => false, 'disabled' => false])

<label @class(['dasher:inline-flex dasher:min-h-6 dasher:items-center dasher:gap-[7px] dasher:text-dashboard-label dasher:text-body', 'dasher:opacity-50' => $disabled])>
    <span class="dasher:relative dasher:flex dasher:shrink-0">
        <input
            type="radio"
            @checked($checked)
            @disabled($disabled)
            {{ $attributes->class('dasher:peer dasher:size-[1.05rem] dasher:appearance-none dasher:rounded-full dasher:border dasher:border-track dasher:bg-panel dasher:checked:border-primary dasher:checked:bg-primary dasher:focus-visible:outline-2 dasher:focus-visible:outline-offset-2 dasher:focus-visible:outline-primary dasher:forced-colors:appearance-auto') }}
        >
        <span class="dasher:pointer-events-none dasher:absolute dasher:inset-0 dasher:m-auto dasher:hidden dasher:size-[0.35rem] dasher:rounded-full dasher:bg-on-primary dasher:peer-checked:block dasher:forced-colors:peer-checked:hidden" aria-hidden="true"></span>
    </span>
    {{ $slot }}
</label>
