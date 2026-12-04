@props(['id', 'disabled' => false])

<x-dasher.text-input :$id :$disabled type="password" {{ $attributes }}>
    <x-slot:trailing>
        <button
            type="button"
            class="dasher:grid dasher:size-8 dasher:place-items-center dasher:rounded-badge dasher:text-muted dasher:hover:text-heading dasher:focus-visible:outline-2 dasher:focus-visible:outline-primary dasher:disabled:opacity-50"
            data-dasher-password-toggle
            aria-controls="{{ $id }}"
            aria-label="Show password"
            aria-pressed="false"
            @disabled($disabled)
        >
            <svg class="dasher:size-4" data-dasher-password-show viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/>
                <circle cx="12" cy="12" r="2.5"/>
            </svg>
            <svg class="dasher:size-4" data-dasher-password-hide hidden viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m3 3 18 18M10.5 6.1A11 11 0 0 1 12 6c6.5 0 10 6 10 6a17 17 0 0 1-2.8 3.2M6 7.7A17 17 0 0 0 2 12s3.5 6 10 6a11 11 0 0 0 4.3-.8"/>
            </svg>
        </button>
    </x-slot:trailing>
</x-dasher.text-input>
