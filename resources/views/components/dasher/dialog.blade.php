@props(['id', 'title', 'side' => 'end'])

<dialog
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-title"
    {{ $attributes->class([
        'dashboard-dialog dasher:fixed dasher:inset-y-0 dasher:m-0 dasher:h-dvh dasher:max-h-dvh dasher:max-w-[85vw] dasher:overflow-y-auto dasher:border-divider dasher:bg-canvas dasher:text-body',
        'dasher:right-auto dasher:left-0 dasher:w-[16.625rem] dasher:border-r' => $side === 'start',
        'dasher:right-0 dasher:left-auto dasher:w-[18.25rem] dasher:border-l dasher:md:w-[22rem]' => $side === 'end',
    ]) }}
>
    <div class="dasher:min-h-full">
        <header class="dasher:flex dasher:min-h-dashboard-topbar dasher:items-center dasher:justify-between dasher:gap-2 dasher:border-b dasher:border-divider dasher:px-4">
            <div id="{{ $id }}-title" class="dasher:font-bold dasher:text-heading">{{ $title }}</div>
            <div class="dasher:flex dasher:items-center dasher:gap-1">
                {{ $actions ?? '' }}
                <form method="dialog">
                    <x-dasher.button type="submit" icon-only aria-label="Tutup {{ $title }}" autofocus>
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" class="dasher:size-5">
                            <path d="m6 6 12 12M18 6 6 18" />
                        </svg>
                    </x-dasher.button>
                </form>
            </div>
        </header>
        {{ $slot }}
    </div>
</dialog>
