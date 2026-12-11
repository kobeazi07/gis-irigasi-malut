@extends('dashboard-static.layout')

@section('title', 'Data Survei Saluran')

@push('page-assets')
    @vite(['resources/css/dashboard-survey-static.css', 'resources/js/dashboard-survey-static.js'])
@endpush

@section('content')
    <div class="dasher:grid dasher:gap-5" data-survey-index>
        <x-dasher.breadcrumb :items="[['label' => 'Survei']]" />

        <header class="dasher:flex dasher:flex-wrap dasher:items-center dasher:justify-between dasher:gap-4">
            <div>
                <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading dasher:md:text-[2rem]/[1.35]">
                    Data Survei Saluran</h1>
                <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">Daftar hasil survei kondisi bangunan
                    irigasi.</p>
            </div>

            <x-dasher.button variant="primary" :href="route('HalamanTambahSurvey')">
                <svg aria-hidden="true" class="dasher:size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                    stroke-width="1.5" stroke-linecap="round">

            <x-dasher.button variant="primary" :href="route('survey.create')">
                <svg aria-hidden="true" class="dasher:size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">

                    <path d="M8 3v10M3 8h10" />
                </svg>
                Tambah survei
            </x-dasher.button>
        </header>

        @if ($riwayatArcgisGagal)
            <x-dasher.card>
                <p role="alert" class="dasher:text-danger-text">Riwayat survei ArcGIS belum dapat dimuat.</p>
            </x-dasher.card>
        @endif

        @if ($survei === [])
            <x-dasher.card>
                <p class="dasher:text-muted">{{ $riwayatArcgisGagal ? 'Belum ada survei lokal.' : 'Belum ada data survei.' }}</p>
            </x-dasher.card>
        @else
<<<<<<< HEAD
            <x-dasher.table caption="Data Survei Bangunan" variant="survey" table-id="survey-building-table"
                class="survey-table" data-survey-table>
                @if ($isSurveyPreview)
                    <x-slot:header-meta>
                        <x-dasher.badge class="dasher:shrink-0">Data contoh</x-dasher.badge>
                    </x-slot:header-meta>
                @endif
=======
            <x-dasher.table caption="Data Survei Bangunan" variant="survey" table-id="survey-building-table" class="survey-table" data-survey-table>
>>>>>>> origin/landing-page-dev
                <x-slot:controls>
                    <div class="survey-table-toolbar">
                        <div
                            class="dasher:flex dasher:items-center dasher:gap-1.5 dasher:text-dashboard-small dasher:text-muted">
                            <label for="survey-page-length">Tampilkan<span class="dasher:sr-only"> entri</span></label>
                            <x-dasher.select id="survey-page-length" class="dasher:h-11!"
                                aria-controls="survey-building-table" data-survey-page-length>
                                @foreach ([5, 10, 25, 50, 100] as $length)
                                    <option value="{{ $length }}" @selected($length === 10)>{{ $length }}
                                    </option>
                                @endforeach
                            </x-dasher.select>
                            <span aria-hidden="true">entri</span>
                        </div>
                        <div class="survey-table-search">
                            <label for="survey-search" class="dasher:sr-only">Cari survei</label>
                            <x-dasher.text-input id="survey-search" type="search" class="dasher:h-11!"
                                placeholder="Cari survei..." aria-controls="survey-building-table" data-survey-search />
                        </div>
                    </div>
                </x-slot:controls>
                <x-slot:head>
                    <tr>
                        <th scope="col" data-survey-desktop>No</th>
                        <th scope="col" data-survey-desktop>ID</th>
                        <th scope="col" data-survey-desktop>Jenis Bangunan</th>
                        <th scope="col" aria-label="Tipe Bangunan"><span data-survey-desktop>Tipe Bangunan</span><span
                                data-survey-mobile>Bangunan</span></th>
                        <th scope="col" data-survey-desktop>Fungsi</th>
                        <th scope="col">Kondisi</th>
                        <th scope="col" data-survey-desktop>Tanggal Survei</th>
                        <th scope="col" data-survey-desktop>Koordinat</th>
                    </tr>
                </x-slot:head>

                @foreach ($survei as $baris)
                    @php
<<<<<<< HEAD
                        if ($isSurveyPreview) {
                            $objectId = $key;
                            $coordinates = $survey['latitude'] . ', ' . $survey['longitude'];
                        } else {
                            $attributes = $survey['attributes'] ?? [];
                            $geometry = $survey['geometry'] ?? [];
                            $objectId = $attributes['objectid'] ?? ($attributes['OBJECTID'] ?? '–');
                            $condition = $attributes['kondisi_bangunan'] ?? '–';
                            $timestamp = $attributes['tanggal_survei'] ?? null;
                            $date = is_numeric($timestamp) ? \Carbon\Carbon::createFromTimestampMs($timestamp) : null;
                            $coordinates = isset($geometry['x'], $geometry['y'])
                                ? $geometry['y'] . ', ' . $geometry['x']
                                : '–';
                            $survey = [
                                'kind' => $attributes['jenis_bangunan'] ?? '–',
                                'type' => $attributes['tipe_bangunan'] ?? '–',
                                'function' => $attributes['fungsi_bangunan'] ?? '–',
                                'condition' => $condition,
                                'tone' => match ($condition) {
                                    'Baik' => 'success',
                                    'Rusak Ringan', 'Rusak Sedang' => 'warning',
                                    'Rusak Berat' => 'danger',
                                    default => 'secondary',
                                },
                                'date' => $date?->toDateString(),
                                'date_label' => $date?->format('d-m-Y'),
                            ];
                        }
=======
                        $tanggal = $baris['tanggal'];
                        $warnaKondisi = match ($baris['kondisi']) {
                            'Baik' => 'success',
                            'Rusak Ringan', 'Rusak Sedang' => 'warning',
                            'Rusak Berat' => 'danger',
                            default => 'secondary',
                        };
>>>>>>> origin/landing-page-dev
                    @endphp
                    <tr>
                        <td data-survey-desktop class="dasher:tabular-nums">{{ $loop->iteration }}</td>
                        <td data-survey-desktop class="dasher:tabular-nums">{{ $baris['id'] }}</td>
                        <td data-survey-desktop>{{ $baris['jenis'] }}</td>
                        <td data-search="{{ $baris['tipe'] }}">
                            <span class="dasher:font-semibold dasher:text-heading">{{ $baris['tipe'] }}</span>
                        </td>
<<<<<<< HEAD
                        <td data-survey-desktop>{{ $survey['function'] }}</td>
                        <td data-search="{{ $survey['condition'] }}">
                            <x-dasher.badge :tone="$survey['tone']"
                                class="survey-condition">{{ $survey['condition'] }}</x-dasher.badge>
=======
                        <td data-survey-desktop>{{ $baris['fungsi'] }}</td>
                        <td data-search="{{ $baris['kondisi'] }}">
                            <x-dasher.badge :tone="$warnaKondisi" class="survey-condition">{{ $baris['kondisi'] }}</x-dasher.badge>
>>>>>>> origin/landing-page-dev
                        </td>
                        <td data-survey-desktop data-order="{{ $tanggal?->toDateString() }}">
                            @if ($tanggal)
                                <time datetime="{{ $tanggal->toDateString() }}">{{ $tanggal->format('d-m-Y') }}</time>
                            @else
                                –
                            @endif
                        </td>
<<<<<<< HEAD
                        <td data-survey-desktop class="dasher:whitespace-nowrap dasher:tabular-nums">{{ $coordinates }}
                        </td>
                        @if ($isSurveyPreview)
                            <td>
                                <div class="dasher:flex dasher:items-center dasher:gap-2">
                                    <x-dasher.button variant="primary" data-survey-photo
                                        data-object-id="{{ $objectId }}" data-building="{{ $survey['type'] }}"
                                        aria-label="Ambil foto untuk {{ $survey['type'] }} (Object ID {{ $objectId }})"
                                        aria-haspopup="dialog" aria-controls="survey-photo-dialog">
                                        <svg aria-hidden="true" class="dasher:size-4" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.75" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path
                                                d="M4 7h4l2-3h4l2 3h4a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2Z" />
                                            <circle cx="12" cy="13" r="3" />
                                        </svg>
                                        Foto
                                    </x-dasher.button>
                                </div>
                            </td>
                        @endif
=======
                        <td data-survey-desktop class="dasher:whitespace-nowrap dasher:tabular-nums">{{ $baris['koordinat'] }}</td>
>>>>>>> origin/landing-page-dev
                    </tr>
                @endforeach
            </x-dasher.table>
        @endif
    </div>
@endsection
