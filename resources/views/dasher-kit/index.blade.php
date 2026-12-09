@extends('dasher-kit.layout')

@section('content')
    @php
        $inventory = json_decode(file_get_contents(resource_path('css/dasher-source/components.json')), true, flags: JSON_THROW_ON_ERROR);
        $sections = [
            ['key' => 'foundations', 'name' => 'Foundations'],
            ...$inventory['sections'],
        ];
    @endphp

    <h1 class="dasher:text-kit-h1 dasher:text-heading">Katalog Dasher UI Kit</h1>
    <p class="dasher:mt-2 dasher:text-kit-body dasher:text-muted">Public Sans · Light dan Dark · 103 spesimen komponen</p>

    <nav aria-label="Bagian katalog" class="dasher:mt-6 dasher:flex dasher:flex-wrap dasher:gap-2">
        @foreach ($sections as $section)
            <a href="#{{ $section['key'] }}" class="dasher:rounded-control dasher:bg-subtle dasher:px-3 dasher:py-2 dasher:text-dashboard-label dasher:text-primary-text">{{ $section['name'] }}</a>
        @endforeach
    </nav>

    <div class="dasher:mt-9 dasher:grid dasher:gap-10">
        @foreach ($sections as $section)
            <section id="{{ $section['key'] }}" aria-labelledby="{{ $section['key'] }}-title" class="dasher:min-w-0 dasher:scroll-mt-20">
                <h2 id="{{ $section['key'] }}-title" class="dasher:mb-4 dasher:text-kit-h2 dasher:text-heading">{{ $section['name'] }}</h2>
                @include('dasher-kit.partials.'.$section['key'])
            </section>
        @endforeach
    </div>
@endsection
