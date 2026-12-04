@php
    $source = json_decode(file_get_contents(resource_path('css/dasher-source/tokens.json')), true, flags: JSON_THROW_ON_ERROR);
    $family = collect($source['variables'])->groupBy(fn (array $token) => str($token['name'])->before('/')->toString());
    $modes = $source['collection']['modes'];
    $typeSamples = [
        'H1' => 'dasher:text-kit-h1',
        'H2' => 'dasher:text-kit-h2',
        'H3' => 'dasher:text-kit-h3',
        'H4' => 'dasher:text-kit-h4',
        'H5' => 'dasher:text-kit-h5',
        'H6' => 'dasher:text-kit-h6',
        'Body' => 'dasher:text-kit-body',
        'Small' => 'dasher:text-kit-small',
    ];
@endphp

<div class="dasher:mb-5 dasher:grid dasher:grid-cols-2 dasher:gap-3 dasher:lg:grid-cols-4">
    @foreach ($typeSamples as $name => $classes)
        <div class="dasher:rounded-section dasher:border dasher:border-divider dasher:bg-panel dasher:p-3" data-dasher-type-sample="{{ $name }}">
            <p class="{{ $classes }}">Dasher</p>
            <p class="dasher:mt-1 dasher:text-kit-small dasher:text-muted">{{ $name }}</p>
        </div>
    @endforeach
</div>

<div class="dasher:grid dasher:gap-2">
    @foreach ($family as $group => $tokens)
        <details class="dasher:rounded-section dasher:border dasher:border-divider dasher:bg-panel">
            <summary class="dasher:cursor-pointer dasher:px-4 dasher:py-3 dasher:font-semibold">
                {{ $group }} <span class="dasher:ml-2 dasher:text-kit-small dasher:font-normal dasher:text-muted">{{ $tokens->count() }} token</span>
            </summary>
            <div class="dasher:overflow-x-auto">
                <table class="dasher:w-full dasher:min-w-[24rem] dasher:table-fixed dasher:text-kit-small">
                    <thead class="dasher:bg-table-head dasher:text-left dasher:text-muted dasher:[&_th]:p-3">
                        <tr>
                            <th scope="col">Token</th>
                            @foreach ($modes as $mode)
                                <th scope="col">{{ $mode['name'] }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="dasher:[&_td]:border-b dasher:[&_td]:border-divider dasher:[&_td]:p-3">
                        @foreach ($tokens as $token)
                            @php($suffix = str($token['name'])->lower()->replaceMatches('/[^a-z0-9-]+/', '-'))
                            <tr data-dasher-token="{{ $token['id'] }}">
                                <td class="dasher:break-words dasher:font-semibold">{{ $token['name'] }}</td>
                                @foreach ($modes as $mode)
                                    @php($value = $token['valuesByMode'][$mode['id']])
                                    <td class="dasher:break-words">
                                        @if ($token['resolvedType'] === 'COLOR')
                                            <span class="dasher:inline-flex dasher:items-center dasher:gap-2">
                                                <span data-dasher-theme="{{ strtolower($mode['name']) }}" aria-hidden="true" class="dasher:inline-block dasher:size-5 dasher:shrink-0 dasher:rounded-badge dasher:border dasher:border-divider" style="background-color:var(--dasher-kit-{{ $suffix }})"></span>
                                                <span>{{ sprintf('#%02X%02X%02X', round($value['r'] * 255), round($value['g'] * 255), round($value['b'] * 255)) }}{{ $value['a'] < 1 ? ' / '.round($value['a'] * 100).'%' : '' }}</span>
                                            </span>
                                        @else
                                            {{ $value }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </details>
    @endforeach
</div>
