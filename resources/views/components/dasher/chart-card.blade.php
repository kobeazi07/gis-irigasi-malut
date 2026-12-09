@props(['title', 'variant', 'series', 'unit' => '$'])

@php
    $colors = match ($variant) {
        'location' => ['primary', 'success', 'info', 'warning'],
        'gender' => ['primary', 'warning', 'danger'],
        default => ['primary', 'warning', 'info', 'danger'],
    };
    $color = fn (int $index): string => 'var(--dasher-kit-color-'.$colors[$index % count($colors)].')';
    $formatValue = fn ($value): string => $unit.number_format($value);
@endphp

<figure {{ $attributes->class(['dasher:min-w-0 dasher:overflow-hidden dasher:rounded-dasher-card dasher:bg-panel dasher:text-body dasher:shadow-dasher-card']) }}>
    <figcaption class="dasher:px-5 dasher:pt-5 dasher:text-lg dasher:font-semibold dasher:text-heading">{{ $title }}</figcaption>

    @switch($variant)
        @case('location')
            @php
                $total = max(1, array_sum(array_column($series, 'value')));
            @endphp
            <svg aria-hidden="true" viewBox="0 0 293 180" class="dasher:mx-auto dasher:my-6 dasher:block dasher:h-57 dasher:w-[calc(100%_-_2.5rem)]">
                {{-- Simplified geography from the FigCraft source map, layer 5655. --}}
                <path fill="var(--dasher-kit-color-secondary-light)" stroke="var(--dasher-panel)" stroke-width=".6" d="
                    M137,99 138,101 133,102 134,100Z
                    M86,129 82,130 81,120 84,119 89,124 90,127 87,127Z
                    M251,79 251,81 247,83 243,82 243,85 242,83 247,81 252,75Z
                    M157,126 161,129 154,133 154,126Z
                    M85,108 88,107 89,110 94,109 95,108 97,112 108,115 104,129 98,131 94,139 90,136 94,133 90,129 90,124 84,120 84,119 80,120 77,117 80,114 80,110 84,110 86,109Z
                    M161,60 163,63 163,64 156,65 156,62Z
                    M160,56 163,52 160,43 163,42 170,46 168,47 164,47 167,51 167,49 169,50 171,47 173,48 173,44 174,45 175,47 181,44 186,45 186,42 193,45 191,41 194,38 196,39 196,47 198,45 197,40 198,38 199,40 200,39 203,39 203,37 208,36 208,34 219,32 222,30 230,33 226,36 234,37 240,37 244,41 244,39 251,40 251,38 258,39 261,41 266,41 268,43 275,44 276,42 280,42 288,47 291,48 289,50 283,48 281,49 283,52 275,55 270,55 268,57 269,60 264,65 264,59 271,52 267,54 266,53 264,53 263,56 252,56 247,61 251,62 252,64 251,68 245,74 244,74 244,72 245,72 247,68 244,69 237,63 235,63 233,67 225,67 217,64 216,67 212,66 208,67 202,65 200,62 197,63 193,61 187,62 186,64 187,66 178,65 176,66 175,68 177,70 175,72 176,75 167,72 170,67 163,64 164,63 159,58Z
                    M255,33 248,34 250,33Z
                    M218,28 214,27 211,25 215,23Z
                    M183,41 179,40 182,34 192,31 184,35 182,38Z
                    M159,69 161,71 160,73 156,73 154,71Z
                    M90,106 91,109 89,110 87,106 88,104Z
                    M134,57 134,58 135,58 134,60 138,65 133,66 135,62 132,59Z
                    M147,109 148,113 146,114 144,112Z
                    M127,101 130,101 130,105 125,102Z
                    M115,19 120,20 111,22 118,22 118,24 124,22 127,23 121,25 122,26 121,28 122,31 119,32 121,35 118,37 119,39 117,38 119,41 116,40 115,42 118,42 105,48 102,55 98,54 93,47 96,42 93,42 93,41 95,41 92,40 93,38 90,35 87,32 81,32 79,31 83,30 78,29 84,27 82,25 88,22 96,21 101,23 99,21 102,20Z
                    M137,102 138,106 135,107 135,102Z
                    M185,93 180,97 179,95 182,95 182,90 185,92Z
                    M90,128 93,131 92,134 90,133 90,132 86,129 87,127Z
                    M256,117 259,119 255,117 252,118 252,113Z
                    M80,114 77,117 81,121 80,126 75,123 71,115 73,115 76,111Z
                    M200,81 197,82 198,84 193,88 195,91 187,90 189,89 187,86 191,86 195,80Z
                    M152,67 149,65 149,63 156,62 156,66Z
                    M157,120 161,122 160,118 164,119 164,122 159,126 155,124Z
                    M160,85 165,85 165,88 163,86 167,93 157,93 157,85Z
                    M152,140 150,135 153,135 153,132 155,133 162,129 162,133 163,133 163,135 160,138Z
                    M76,111 72,114 72,110Z
                    M150,116 151,118 154,117 155,120 156,120 155,121 156,125 147,125 148,120 147,116Z
                    M180,75 178,72 180,71 180,70 177,70 175,68 176,66 178,65 187,66 187,62 193,61 197,63 199,62 202,66 208,67 202,72 202,74 197,73 192,76 190,73 184,71 182,72 182,75Z
                    M168,99 175,105 173,107 168,108 164,104Z
                    M162,129 158,126 161,124 164,125Z
                    M135,73 139,75 136,79 132,80 131,79 132,75 130,74Z
                    M177,122 174,132 172,130 173,125 177,121Z
                    M123,93 132,81 135,81 136,84 130,87 125,93Z
                    M195,75 196,76 193,76 191,79 185,74 183,75 183,72 190,73 192,76Z
                    M219,93 216,96 217,102 216,97 214,98 212,93 216,87 216,91Z
                    M128,101 128,98 133,98 132,90 140,95 140,98 134,100 132,102Z
                    M220,66 227,68 232,67 231,69 234,70 222,75 215,74 211,71 208,67 212,66 216,67 217,65Z
                    M133,90 132,98 127,99 124,97 123,94 126,93 127,90 130,88Z
                    M162,108 165,108 165,109 161,112Z
                    M233,107 231,107 230,110 226,110 232,105Z
                    M44,84 55,86 58,90 57,92 59,96 63,96 66,93 66,96 62,99 53,96 48,92 44,88 42,84Z
                    M140,66 143,68 142,70 143,73 136,74 136,71 133,68Z
                    M160,43 162,52 160,54 156,55 154,52 158,49 154,43 157,44 159,42Z
                    M160,40 162,43 160,43 159,42 157,44 154,43 151,44 147,50 146,56 142,57 141,53 149,45 153,42Z
                    M158,25 159,26 156,27 151,25Z
                    M152,26 154,28 150,31 146,26Z
                    M154,126 153,135 150,135 147,125Z
                    M148,92 150,94 148,101 138,100 137,99 140,98 141,95Z
                    M148,101 144,107 139,106 141,100Z
                    M277,146 278,147 275,151 272,151Z
                    M133,103 135,103 135,107 131,107 130,103Z
                    M79,101 78,105 82,106 82,109 80,110 80,114 73,110 74,104Z
                    M241,67 243,69 246,68 246,71 241,75 232,78 236,79 234,81 236,84 236,87 233,91 227,94 223,92 220,93 218,93 216,91 217,88 215,86 209,88 203,86 197,78 202,75 202,72 208,67 211,71 215,74 222,75 234,70 231,69 234,67 235,63 239,64Z
                    M149,102 150,109 145,109 145,106 147,105 149,101Z
                    M80,158 79,159 76,158 76,154 78,148 77,148 80,126 82,130 80,137 79,150 77,155 78,158Z
                    M91,66 94,70 89,69Z
                    M23,43 26,44 33,41 43,44 45,45 49,46 51,44 55,45 58,44 59,46 61,43 59,40 61,39 66,46 68,42 71,44 71,46 67,47 60,54 60,56 62,59 70,61 72,65 72,61 75,59 73,57 74,52 77,52 80,54 82,57 84,55 87,60 92,64 88,66 83,66 79,70 84,67 85,71 88,70 84,73 82,71 81,69 79,72 70,75 72,72 67,68 37,67 34,66 31,60 27,55 25,56 23,55Z
                    M81,20 87,21 82,23 83,23 79,26 74,27 76,28 72,31 74,31 64,32 65,30 68,30 66,29 68,27 67,25 71,25 66,25 63,22 73,20Z
                    M67,37 67,38 70,36 71,39 74,38 81,41 82,43 81,44 87,47 85,49 82,47 84,52 81,50 83,53 76,49 73,49 77,48 78,45 73,42 65,41 64,39Z
                    M60,31 64,33 72,34 62,34 61,32 58,31Z
                    M66,26 63,29 59,25 62,23Z
                    M55,36 58,36 58,39 54,38 55,38Z
                    M44,37 48,38 49,40 49,37 50,37 55,42 54,44 43,43 42,42 46,41 41,41 43,40 40,40Z
                    M49,32 51,33 51,34 45,35 46,34 42,34 43,32 48,34 47,32Z
                    M39,40 35,39 36,36 43,37Z
                    M152,108 150,114 147,115 146,113 149,112 148,109Z
                    M150,109 149,105 155,102 159,107 153,107Z
                    M158,107 162,108 160,113 162,118 160,118 161,122 155,120 155,117 151,117 150,116 147,116 150,114 152,107Z
                    M166,83 167,80 171,79 170,82Z
                    M202,74 194,77 196,76 195,74Z
                    M165,111 166,107 171,108 171,112 169,115Z
                    M157,104 158,103 162,103 164,101 164,105 165,106 162,108Z
                    M224,99 223,102 221,102 221,99Z
                    M239,79 238,77 243,74Z
                    M171,112 170,109 178,101 176,107Z
                    M127,99 127,101 124,101 126,100 123,99 125,97Z
                    M175,87 179,92 182,93 182,94 172,97 165,87 169,84Z
                    M156,47 151,52 152,55 150,60 148,61 146,57 147,51 151,45 154,43 156,45Z
                    M165,103 164,101 162,103 156,104 155,101 157,93 167,93 168,96Z
                    M147,69 143,69 144,67 142,67 144,61 148,63Z
                    M172,99 172,97 177,96 179,95 180,97 173,100Z
                    M144,80 144,89 147,91 140,95 130,87 136,84 136,81Z
                    M60,67 64,69 62,70 69,71 65,72 66,75 68,71 70,75 82,70 82,72 76,77 76,79 75,77 75,81 71,84 72,90 69,86 60,86 58,89 50,84 42,83 36,76 36,68 37,70 37,68Z
                    M11,40 22,43 22,55 25,57 27,56 31,61 28,57 21,55 17,54 14,56 15,54 8,60 3,62 9,57 5,57 3,55 2,53 6,51 6,49 1,48 6,47 2,44Z
                    M93,139 90,140 90,136Z
                    M224,99 223,99 222,96 219,96 220,93Z
                    M167,75 172,75 173,79 161,80 159,78 161,76Z
                    M146,80 146,84 145,85 143,82 144,80Z
                    M181,75 183,75 185,74 191,79 188,81 184,78 181,79Z
                    M194,77 193,77 197,77 198,79 195,80 195,78 192,79 192,77Z
                    M218,101 216,96 218,94 219,97 221,96 223,98Z
                    M156,95 155,102 150,105 148,99 150,94 149,92Z
                    M157,84 157,94 150,91 148,92 145,89 146,83 152,86 154,84Z
                    M78,102 79,104 80,101 86,102 88,104 88,107 84,108 85,109 83,110 82,106 78,105Z
                    M195,80 191,86 187,86 187,81 194,78Z
                    M173,79 176,84 175,86 169,84Z
                    M125,47 126,49 122,51 119,50 119,48 117,48Z
                    M173,79 173,77 176,77 178,80 183,79 186,80 186,86 188,89 187,90 179,88 174,83Z
                    M147,70 148,70 147,73 152,76 151,76 150,78 145,73 143,72 143,71Z
                    M224,93 223,95 226,101 222,104 224,98 220,92 223,92Z
                    M81,158 78,156 80,137 83,130 86,129 90,132 89,134 93,133 90,136 90,143 84,146 85,148 82,151 83,153 81,156Z
                    M229,133 230,129 235,127 239,123 242,123 244,120 248,121 247,123 251,126 253,120 262,134 259,143 256,144 251,143 249,140 248,141 249,139 247,140 244,137 232,140Z
                    M203,86 202,87 208,89 209,88 212,89 214,87 216,88 212,93 212,90 209,89 209,93 202,98 200,104 196,93 194,94 193,91 195,91 194,88 198,84 197,82 200,81 201,84Z
                    M161,115 162,112 167,114 169,119 165,120Z
                    M246,112 247,114 249,112 251,113 251,118 249,118 249,115 245,114 246,113 243,112Z
                    M231,114 227,113 226,110 230,110 233,108 233,110Z
                    M223,116 215,107 221,111Z
                    M160,71 161,70 160,68 155,68 156,65 164,64 169,67 169,69 165,70 166,71 164,72 163,70Z
                    M165,122 165,120 170,120 170,123 165,127 166,131 163,133 164,125 162,123 164,123 166,125Z
                " />
                @foreach ($series as $location)
                    @isset($location['coordinates'])
                        <circle cx="{{ $location['coordinates'][0] }}" cy="{{ $location['coordinates'][1] }}" r="2.25" fill="{{ $color($loop->index) }}" stroke="var(--dasher-panel)" stroke-width="0.75" />
                    @endisset
                @endforeach
            </svg>
            <dl class="dasher:grid dasher:gap-2 dasher:px-5 dasher:pb-5 dasher:text-dashboard-label">
                @foreach ($series as $location)
                    <div class="dasher:grid dasher:grid-cols-[minmax(0,1fr)_auto] dasher:gap-x-3 dasher:gap-y-1">
                        <dt>{{ $location['label'] }}</dt>
                        <dd class="dasher:text-right dasher:tabular-nums">{{ $formatValue($location['value']) }}</dd>
                        <dd aria-hidden="true" class="dasher:col-span-2 dasher:h-1.5 dasher:overflow-hidden dasher:rounded-full dasher:bg-track">
                            <span class="dasher:block dasher:h-full" style="width: {{ max(0, $location['value'] / $total * 100) }}%; background-color: {{ $color($loop->index) }}"></span>
                        </dd>
                    </div>
                @endforeach
            </dl>
            @break

        @case('revenue')
            @php
                $chartId = 'dasher-revenue-'.\Illuminate\Support\Str::uuid();
            @endphp
            <div data-dasher-tabs class="dasher:px-5 dasher:pb-6">
                <div role="tablist" aria-label="{{ $title }}" class="dasher:my-8 dasher:grid dasher:grid-cols-2 dasher:gap-2 dasher:rounded-section dasher:bg-table-head dasher:p-3">
                    @foreach ($series as $entry)
                        <button
                            type="button"
                            id="{{ $chartId }}-tab-{{ $loop->index }}"
                            role="tab"
                            aria-controls="{{ $chartId }}-panel-{{ $loop->index }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            tabindex="{{ $loop->first ? 0 : -1 }}"
                            class="dasher:min-w-0 dasher:rounded-section dasher:px-2 dasher:py-4 dasher:text-left dasher:aria-selected:bg-panel dasher:aria-selected:shadow-sm dasher:sm:px-3"
                        >
                            <span class="dasher:flex dasher:items-center dasher:gap-2 dasher:text-dashboard-label">
                                <span aria-hidden="true" class="dasher:size-2.5 dasher:shrink-0 dasher:rounded-full" style="background-color: {{ $color($loop->index) }}"></span>
                                {{ $entry['label'] }}
                            </span>
                            <span class="dasher:mt-3 dasher:block dasher:text-lg dasher:font-bold dasher:text-heading dasher:tabular-nums dasher:sm:text-2xl">{{ $formatValue($entry['value']) }}</span>
                        </button>
                    @endforeach
                </div>
                @foreach ($series as $entry)
                    @php($points = $entry['points'] ?? [])
                    <div
                        id="{{ $chartId }}-panel-{{ $loop->index }}"
                        role="tabpanel"
                        aria-labelledby="{{ $chartId }}-tab-{{ $loop->index }}"
                        tabindex="0"
                        @if (! $loop->first) hidden @endif
                    >
                        @if ($points)
                            <div
                                data-dasher-chart="area"
                                data-chart-labels="{{ json_encode(array_keys($points), JSON_THROW_ON_ERROR) }}"
                                data-chart-values="{{ json_encode(array_values($points), JSON_THROW_ON_ERROR) }}"
                                data-chart-colors="{{ $colors[$loop->index % count($colors)] }}"
                                data-chart-name="{{ $entry['label'] }}"
                                data-chart-unit="{{ $unit }}"
                                class="dasher:h-44"
                                aria-hidden="true"
                            ></div>
                        @endif
                        <ol class="dasher:sr-only">
                            @foreach ($points as $label => $value)
                                <li>{{ $label }}: {{ $formatValue($value) }}</li>
                            @endforeach
                        </ol>
                    </div>
                @endforeach
            </div>
            @break

        @case('product')
            <div
                data-dasher-chart="donut"
                data-chart-labels="{{ json_encode(array_column($series, 'label'), JSON_THROW_ON_ERROR) }}"
                data-chart-values="{{ json_encode(array_column($series, 'share'), JSON_THROW_ON_ERROR) }}"
                data-chart-colors="{{ implode(' ', $colors) }}"
                class="dasher:mx-auto dasher:my-8 dasher:size-36"
                aria-hidden="true"
            ></div>
            <dl class="dasher:grid dasher:gap-2 dasher:px-5 dasher:pb-5 dasher:text-dashboard-label">
                @foreach ($series as $entry)
                    <div class="dasher:grid dasher:grid-cols-[minmax(0,1fr)_auto] dasher:gap-2">
                        <dt class="dasher:flex dasher:items-center dasher:gap-2">
                            <span aria-hidden="true" class="dasher:size-2.5 dasher:shrink-0 dasher:rounded-full" style="background-color: {{ $color($loop->index) }}"></span>
                            {{ $entry['label'] }}
                        </dt>
                        <dd class="dasher:text-right dasher:tabular-nums">
                            {{ $formatValue($entry['value']) }}
                            <span class="dasher:ml-1 dasher:text-muted">{{ $entry['share'] }}%</span>
                        </dd>
                    </div>
                @endforeach
            </dl>
            @break

        @case('gender')
            @php($visibleSeries = array_slice($series, 0, 3))
            <div
                data-dasher-chart="radialBar"
                data-chart-labels="{{ json_encode(array_column($visibleSeries, 'label'), JSON_THROW_ON_ERROR) }}"
                data-chart-values="{{ json_encode(array_column($visibleSeries, 'value'), JSON_THROW_ON_ERROR) }}"
                data-chart-colors="{{ implode(' ', $colors) }}"
                class="dasher:mx-auto dasher:my-5 dasher:size-36"
                aria-hidden="true"
            ></div>
            <dl class="dasher:flex dasher:flex-wrap dasher:justify-center dasher:gap-x-5 dasher:gap-y-2 dasher:border-t dasher:border-divider dasher:px-5 dasher:py-4 dasher:text-dashboard-label">
                @foreach ($visibleSeries as $entry)
                    <div>
                        <dt class="dasher:flex dasher:items-center dasher:gap-1.5">
                            <span aria-hidden="true" class="dasher:size-2.5 dasher:shrink-0 dasher:rounded-full" style="background-color: {{ $color($loop->index) }}"></span>
                            {{ $entry['label'] }}
                        </dt>
                        <dd class="dasher:sr-only">{{ $entry['value'] }}%</dd>
                    </div>
                @endforeach
            </dl>
            @break
    @endswitch
</figure>
