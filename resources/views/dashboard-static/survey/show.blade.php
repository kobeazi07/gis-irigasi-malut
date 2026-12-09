@extends('dashboard-static.layout')

@section('title', 'Rincian Survei')

@section('content')
    <div class="dasher:grid dasher:gap-5">
        <x-dasher.breadcrumb :items="[
            ['label' => 'Survei', 'href' => route('dashboard-static.survey.index')],
            ['label' => 'Rincian survei'],
        ]" />

        <header>
            <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading dasher:md:text-[2rem]/[1.35]">Rincian Survei</h1>
            <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">Contoh rincian hasil survei bangunan irigasi.</p>
        </header>

        <x-dasher.card>
            <div class="dasher:flex dasher:flex-wrap dasher:items-center dasher:justify-between dasher:gap-2 dasher:border-b dasher:border-divider dasher:pb-4">
                <h2 class="dasher:text-lg dasher:font-bold dasher:text-heading">{{ $survey['type'] }}</h2>
                <x-dasher.badge :tone="$survey['tone']">{{ $survey['condition'] }}</x-dasher.badge>
            </div>

            <dl class="dasher:grid dasher:grid-cols-2 dasher:gap-x-4 dasher:gap-y-5 dasher:pt-4">
                @foreach ([
                    ['Object ID', $objectId],
                    ['Jenis Bangunan', $survey['kind']],
                    ['Fungsi', $survey['function']],
                    ['Tanggal Survei', $survey['date_label']],
                    ['Latitude', $survey['latitude']],
                    ['Longitude', $survey['longitude']],
                ] as [$label, $value])
                    <div>
                        <dt class="dasher:text-dashboard-small dasher:text-muted">{{ $label }}</dt>
                        <dd class="dasher:mt-1 dasher:text-dashboard-label dasher:font-semibold dasher:text-heading dasher:tabular-nums">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </x-dasher.card>

        <x-dasher.button variant="outline" :href="route('dashboard-static.survey.index')" class="dasher:justify-self-start">
            Kembali ke daftar
        </x-dasher.button>
    </div>
@endsection
