@extends('dashboard-static.layout')

@section('title', 'Data Survei Saluran')

@push('page-assets')
    @vite(['resources/css/dashboard-survey-static.css', 'resources/js/dashboard-survey-static.js'])
@endpush

@section('content')

    <div class="dasher:grid dasher:gap-5" data-survey-index
        @if ($uuidDraftTersimpan = session('survei_draft_tersimpan'))
            data-survey-draft-tersimpan="{{ auth()->id() . ':' . $uuidDraftTersimpan }}"
        @endif>

        {{-- Breadcrumb --}}
        <x-dasher.breadcrumb :items="[['label' => 'Survei']]" />

        {{-- Header halaman --}}
        <header class="dasher:flex dasher:flex-wrap dasher:items-center dasher:justify-between dasher:gap-4">

            <div>
                <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading dasher:md:text-[2rem]/[1.35]">
                    Data Survei Saluran
                </h1>

                <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">
                    Daftar hasil survei kondisi bangunan irigasi.
                </p>
            </div>

            <x-dasher.button variant="primary" :href="route('survey.create')">
                <svg aria-hidden="true" class="dasher:size-4" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                    stroke-width="1.5" stroke-linecap="round">
                    <path d="M8 3v10M3 8h10" />
                </svg>

                Tambah survei
            </x-dasher.button>

        </header>

        {{-- Tabel survei --}}
        @if (count($survei) > 0)

            <x-dasher.table caption="Data Survei Bangunan" variant="survey" table-id="survey-building-table"
                class="survey-table" data-survey-table>

                {{-- Kontrol tabel --}}
                <x-slot:controls>

                    <div class="survey-table-toolbar">

                        {{-- Jumlah entri --}}
                        <div
                            class="dasher:flex dasher:items-center dasher:gap-1.5 dasher:text-dashboard-small dasher:text-muted">

                            <label for="survey-page-length">
                                Tampilkan
                                <span class="dasher:sr-only"> entri</span>
                            </label>

                            <x-dasher.select id="survey-page-length" class="dasher:h-11!"
                                aria-controls="survey-building-table" data-survey-page-length>
                                @foreach ([5, 10, 25, 50, 100] as $length)
                                    <option value="{{ $length }}" @selected($length === 10)>
                                        {{ $length }}
                                    </option>
                                @endforeach
                            </x-dasher.select>

                            <span aria-hidden="true">entri</span>

                        </div>

                        {{-- Pencarian --}}
                        <div class="survey-table-search">

                            <label for="survey-search" class="dasher:sr-only">
                                Cari survei
                            </label>

                            <x-dasher.text-input id="survey-search" type="search" class="dasher:h-11!"
                                placeholder="Cari survei..." aria-controls="survey-building-table" data-survey-search />

                        </div>

                    </div>

                </x-slot:controls>

                {{-- Header tabel --}}
                <x-slot:head>
                    <tr>
                        <th scope="col" data-survey-desktop>No</th>
                        <th scope="col" data-survey-desktop>Jenis Bangunan</th>

                        <th scope="col" aria-label="Tipe Bangunan">
                            <span data-survey-desktop>Tipe Bangunan</span>
                            <span data-survey-mobile>Bangunan</span>
                        </th>

                        <th scope="col" data-survey-desktop>Fungsi</th>
                        <th scope="col">Kondisi</th>
                        <th scope="col" data-survey-desktop>Tanggal Survei</th>
                        <th scope="col" data-survey-desktop>Koordinat</th>
                        <th scope="col" data-survey-desktop>AKsi</th>
                    </tr>
                </x-slot:head>

                {{-- Data tabel --}}
                @foreach ($survei as $baris)
                    @php
                        $tanggal = $baris['tanggal'] ?? null;

                        if ($tanggal && !$tanggal instanceof \DateTimeInterface) {
                            $tanggal = \Carbon\Carbon::parse($tanggal);
                        }

                        $kondisi = $baris['kondisi'] ?? '–';

                        $tone = match ($kondisi) {
                            'Baik' => 'success',
                            'Rusak Ringan', 'Rusak Sedang' => 'warning',
                            'Rusak Berat' => 'danger',
                            default => 'secondary',
                        };
                    @endphp

                    <tr>

                        {{-- Nomor --}}
                        <td data-survey-desktop class="dasher:tabular-nums">
                            {{ $loop->iteration }}
                        </td>

                        {{-- Jenis bangunan --}}
                        <td data-survey-desktop>
                            {{ $baris['jenis'] ?? '–' }}
                        </td>

                        {{-- Tipe bangunan --}}
                        <td data-search="{{ $baris['tipe'] ?? '' }}">
                            <span class="dasher:font-semibold dasher:text-heading">
                                {{ $baris['tipe'] ?? '–' }}
                            </span>
                        </td>

                        {{-- Fungsi --}}
                        <td data-survey-desktop>
                            {{ $baris['fungsi'] ?? '–' }}
                        </td>

                        {{-- Kondisi --}}
                        <td data-search="{{ $kondisi }}">
                            <x-dasher.badge :tone="$tone" class="survey-condition">
                                {{ $kondisi }}
                            </x-dasher.badge>
                        </td>

                        {{-- Tanggal survei --}}
                        <td data-survey-desktop data-order="{{ $tanggal?->toDateString() ?? '' }}">
                            @if ($tanggal)
                                <time datetime="{{ $tanggal->toDateString() }}">
                                    {{ $tanggal->format('d-m-Y') }}
                                </time>
                            @else
                                –
                            @endif
                        </td>

                        {{-- Koordinat --}}
                        <td data-survey-desktop class="dasher:whitespace-nowrap dasher:tabular-nums">
                            {{ $baris['koordinat'] ?? '–' }}
                        </td>
                        {{-- aksi --}}
                        <td data-survey-desktop>
                            <div class="dasher:flex dasher:items-center dasher:justify-center dasher:gap-3">

                                {{-- Lihat detail --}}
                                <a href="{{ route('survey.detail', $baris['id']) }}" class="btn btn-sm btn-outline-success"
                                    title="Lihat detail">

                                    <!-- SVG mata tetap seperti sebelumnya -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" class="bi bi-eye-fill" viewBox="0 0 16 16">
                                        <path d="M10.5 8a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0" />
                                        <path
                                            d="M0 8s3-5.5 8-5.5S16 8 16 8s-3 5.5-8 5.5S0 8 0 8m8 3.5a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7" />
                                    </svg>
                                </a>

                                {{-- Hapus --}}
                                <form action="{{ route('survey.delete', $baris['id']) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data survei ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <!-- SVG trash tetap seperti sebelumnya -->
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" class="bi bi-trash-fill" viewBox="0 0 16 16">
                                            <path
                                                d="M2.5 1a1 1 0 0 0-1 1v1a1 1 0 0 0 1 1H3v9a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V4h.5a1 1 0 0 0 1-1V2a1 1 0 0 0-1-1H10a1 1 0 0 0-1-1H7a1 1 0 0 0-1 1zm3 4a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 .5-.5M8 5a.5.5 0 0 1 .5.5v7a.5.5 0 0 1-1 0v-7A.5.5 0 0 1 8 5m3 .5v7a.5.5 0 0 1-1 0v-7a.5.5 0 0 1 1 0" />
                                        </svg>
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @endforeach

            </x-dasher.table>
        @else
            {{-- Data kosong --}}
            <x-dasher.card>
                <div class="dasher:py-6 dasher:text-center">
                    <p class="dasher:font-semibold dasher:text-heading">
                        Belum ada data survei.
                    </p>

                    <p class="dasher:mt-1 dasher:text-muted">
                        Data hasil survei akan ditampilkan di sini.
                    </p>
                </div>
            </x-dasher.card>

        @endif

    </div>

@endsection
