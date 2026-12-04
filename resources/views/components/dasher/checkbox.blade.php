@props(['checked' => false, 'disabled' => false])

<label @class(['dasher:inline-flex dasher:min-h-6 dasher:items-center dasher:gap-[7px] dasher:text-dashboard-label dasher:text-body', 'dasher:opacity-50' => $disabled])>
    <span class="dasher:relative dasher:flex dasher:shrink-0">
        <input
            type="checkbox"
            @checked($checked)
            @disabled($disabled)
            {{ $attributes->class('dasher:peer dasher:size-[1.05rem] dasher:appearance-none dasher:rounded-[0.35rem] dasher:border dasher:border-track dasher:bg-panel dasher:checked:border-primary dasher:checked:bg-primary dasher:focus-visible:outline-2 dasher:focus-visible:outline-offset-2 dasher:focus-visible:outline-primary dasher:forced-colors:appearance-auto') }}
        >
        <svg class="dasher:pointer-events-none dasher:absolute dasher:inset-0 dasher:m-auto dasher:hidden dasher:size-3 dasher:text-on-primary dasher:peer-checked:block dasher:forced-colors:peer-checked:hidden" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m2 6 2.5 2.5L10 3"/>
        </svg>
    </span>
    {{ $slot }}
</label>
