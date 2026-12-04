@php
    $avatarSizes = ['XS' => 'xs', 'S' => 'sm', 'M' => 'md', 'L' => 'lg', 'XL' => 'xl', 'XXL' => 'xxl'];
    $progressValues = ['primary' => 75, 'warning' => 55, 'danger' => 35, 'info' => 60];
@endphp

<div class="dasher:grid dasher:gap-6">
    @foreach ($section['families'] as $family)
        <div>
            <h3 class="dasher:mb-3 dasher:text-kit-h5 dasher:text-heading">{{ str($family['name'])->after(' / ') }}</h3>
            <div class="dasher:grid dasher:grid-cols-[repeat(auto-fit,minmax(min(100%,9.75rem),1fr))] dasher:gap-3 dasher:md:grid-cols-3 dasher:xl:grid-cols-4">
                @foreach ($family['samples'] as $sample)
                    @php
                        $variants = [];
                        foreach (explode(', ', $sample['name']) as $part) {
                            [$property, $value] = explode('=', $part, 2);
                            $variants[$property] = $value;
                        }
                        $tone = strtolower($variants['Tone'] ?? 'primary');
                    @endphp
                    <article class="dasher-specimen" data-dasher-specimen="{{ $sample['id'] }}"
                        @if ($family['id'] === 6609 && $variants['Style'] === 'Outline' && in_array($tone, ['light', 'white'], true))
                            data-dasher-theme="dark"
                        @endif
                    >
                        <h4 class="dasher-specimen-title">{{ implode(' · ', array_diff($variants, ['Default', 'Medium'])) }}</h4>
                        @switch($family['id'])
                            @case(6609)
                                <x-dasher.button
                                    :variant="strtolower($variants['Style'])"
                                    :tone="$tone"
                                    :size="strtolower($variants['Size'])"
                                    :disabled="$variants['State'] === 'Disabled'"
                                    :data-dasher-preview-state="strtolower($variants['State'])"
                                >Button</x-dasher.button>
                                @break

                            @case(6618)
                                <x-dasher.icon-button :variant="strtolower($variants['Style'])" :aria-label="$variants['Style'].' icon button'">
                                    <svg class="dasher:size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                                        <path d="M12 5v14M5 12h14" />
                                    </svg>
                                </x-dasher.icon-button>
                                @break

                            @case(6643)
                                <x-dasher.badge :variant="strtolower($variants['Style'])" :tone="$tone">{{ $variants['Tone'] }}</x-dasher.badge>
                                @break

                            @case(6668)
                                <x-dasher.avatar
                                    :size="$avatarSizes[$variants['Size']]"
                                    :src="$variants['Appearance'] === 'Photo' ? asset('assets/dasher-kit/avatar.png') : null"
                                    name="John Carter"
                                    initials="JC"
                                />
                                @break

                            @case(6677)
                                <x-dasher.progress :tone="$tone" size="medium" :value="$progressValues[$tone]" :label="$variants['Tone'].' progress'" />
                                @break
                        @endswitch
                    </article>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
