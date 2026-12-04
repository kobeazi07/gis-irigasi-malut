<div class="dasher:grid dasher:gap-6">
    @foreach ($section['families'] as $family)
        <div>
            <h3 class="dasher:mb-3 dasher:text-kit-h5 dasher:text-heading">{{ str($family['name'])->after(' / ') }}</h3>
            <div class="dasher-specimen-grid">
                @foreach ($family['samples'] as $sample)
                    @php
                        $id = 'dasher-control-'.$sample['id'];
                        $label = str_replace(['State=', 'Size='], '', $sample['name']);
                    @endphp
                    <article class="dasher-specimen" data-dasher-specimen="{{ $sample['id'] }}">
                        <h4 class="dasher-specimen-title">{{ str($label)->afterLast(' / ') }}</h4>
                        @switch($family['id'])
                            @case(6874)
                                <x-dasher.text-input
                                    :$id
                                    :name="$id"
                                    aria-label="Email address"
                                    type="email"
                                    placeholder="Enter your email"
                                    :size="match ($sample['id']) { 6870 => 'small', 6872 => 'large', default => 'medium' }"
                                    :value="$sample['id'] === 6865 ? 'name@' : null"
                                    :error="$sample['id'] === 6865 ? 'Please enter a valid email address.' : null"
                                    :disabled="$sample['id'] === 6868"
                                    :data-dasher-preview-state="$sample['id'] === 6863 ? 'focus' : null"
                                />
                                @break

                            @case(6875)
                                <x-dasher.select :$id :name="$id" aria-label="Select an option">
                                    <option value="">Select an option</option>
                                    <option value="first">First option</option>
                                    <option value="second">Second option</option>
                                </x-dasher.select>
                                @break

                            @case(6878)
                                <x-dasher.textarea :$id :name="$id" aria-label="Message" placeholder="Write a message" />
                                @break

                            @case(6880)
                                <x-dasher.input-group :$id :name="$id" type="search" aria-label="Search input" placeholder="Search">
                                    <svg class="dasher:size-4" aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                                        <circle cx="10.5" cy="10.5" r="5.5" />
                                        <path d="m15 15 4 4" />
                                    </svg>
                                </x-dasher.input-group>
                                @break

                            @case(6887)
                                <x-dasher.password-field :$id :name="$id" aria-label="Password example" placeholder="Enter your password" autocomplete="off" />
                                @break

                            @case(6889)
                                <x-dasher.otp-input :name="$id" label="Example one-time code" />
                                @break

                            @case(6911)
                                <x-dasher.checkbox :name="$id" :checked="$sample['id'] === 6899" :disabled="$sample['id'] === 6905">Checkbox</x-dasher.checkbox>
                                @break

                            @case(6929)
                                <x-dasher.radio name="dasher-radio-example" :value="$id" :checked="$sample['id'] === 6917" :disabled="$sample['id'] === 6923">Radio</x-dasher.radio>
                                @break

                            @case(6948)
                                <x-dasher.switch :name="$id" :checked="$sample['id'] === 6936" :disabled="$sample['id'] === 6942">Switch</x-dasher.switch>
                                @break
                        @endswitch
                    </article>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
