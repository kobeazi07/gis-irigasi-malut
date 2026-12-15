@extends('dashboard-static.layout')

@section('title', 'Data Maps')

@push('page-assets')
    @vite(['resources/css/dashboard-survey-static.css', 'resources/js/dashboard-survey-static.js'])
@endpush

@section('content')
    <style>
        /* ========================================
       DIALOG EDIT MAPS
    ======================================== */

        #modalEditMaps {
            position: fixed;
            inset: 0;
            margin: auto;
            padding: 0;
            width: min(600px, calc(100% - 32px));
            max-width: 600px;
            max-height: min(90vh, 760px);
            height: fit-content;
            overflow: auto;

            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background: #ffffff;
            color: #1f2937;

            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }

        #modalEditMaps::backdrop {
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(3px);
        }

        /* Konten utama */
        #modalEditMaps .color-dialog-content {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        /* Header */
        #modalEditMaps .color-dialog-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding: 22px 24px;
            border-bottom: 1px solid #e5e7eb;
        }

        #modalEditMaps .color-dialog-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
            color: #111827;
        }

        #modalEditMaps .color-dialog-description {
            margin: 6px 0 0;
            font-size: 13px;
            line-height: 1.5;
            color: #6b7280;
        }

        #modalEditMaps .color-dialog-close {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            flex-shrink: 0;

            border: none;
            border-radius: 8px;
            background: transparent;
            color: #6b7280;
            font-size: 25px;
            cursor: pointer;
        }

        #modalEditMaps .color-dialog-close:hover {
            background: #f3f4f6;
            color: #111827;
        }

        /* Body */
        #modalEditMaps .color-dialog-body {
            display: grid;
            gap: 20px;
            padding: 24px;
        }

        #modalEditMaps .color-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        #modalEditMaps .color-field label {
            font-size: 14px;
            font-weight: 600;
            color: #374151;
        }

        /* Input DI */
        #modalEditMaps input[name="di"] {
            width: 100%;
            min-height: 44px;
            padding: 10px 12px;

            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #ffffff;
            color: #111827;
            font-size: 14px;
            outline: none;
        }

        #modalEditMaps input[name="di"]:focus,
        #modalEditMaps textarea[name="embed"]:focus {
            border-color: #16a34a;
            box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.12);
        }

        /* Textarea Embed */
        #modalEditMaps textarea[name="embed"] {
            display: block;
            width: 100%;
            min-height: 180px;
            max-height: 320px;
            padding: 12px;

            border: 1px solid #d1d5db;
            border-radius: 8px;
            background: #f9fafb;
            color: #374151;

            font-family: Consolas, Monaco, monospace;
            font-size: 12px;
            line-height: 1.6;

            resize: vertical;
            outline: none;
            overflow: auto;
        }

        /* Footer */
        #modalEditMaps .color-dialog-footer {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;

            padding: 18px 24px;
            border-top: 1px solid #e5e7eb;
            background: #f9fafb;
        }

        #modalEditMaps .btn-dialog-cancel,
        #modalEditMaps .btn-dialog-save {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;

            min-height: 40px;
            padding: 9px 16px;

            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s ease;
        }

        #modalEditMaps .btn-dialog-cancel {
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
        }

        #modalEditMaps .btn-dialog-cancel:hover {
            background: #f3f4f6;
        }

        #modalEditMaps .btn-dialog-save {
            border: 1px solid #15803d;
            background: #15803d;
            color: #ffffff;
        }

        #modalEditMaps .btn-dialog-save:hover {
            background: #166534;
        }

        /* Mobile */
        @media (max-width: 576px) {
            #modalEditMaps {
                width: calc(100% - 24px);
                max-height: 92vh;
                border-radius: 12px;
            }

            #modalEditMaps .color-dialog-header,
            #modalEditMaps .color-dialog-body {
                padding: 18px;
            }

            #modalEditMaps .color-dialog-footer {
                padding: 16px 18px;
            }

            #modalEditMaps textarea[name="embed"] {
                min-height: 150px;
            }
        }
    </style>

    <div class="dasher:grid dasher:gap-5" data-survey-index>

        {{-- Breadcrumb --}}
        <x-dasher.breadcrumb :items="[['label' => 'Data Maps']]" />

        {{-- Header halaman --}}
        <header class="dasher:flex dasher:flex-wrap dasher:items-center dasher:justify-between dasher:gap-4">

            <div>
                <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading dasher:md:text-[2rem]/[1.35]">
                    Data Maps
                </h1>

                <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">
                    Daftar peta virtual tour daerah irigasi.
                </p>
            </div>

        </header>

        {{-- Tabel Maps --}}
        @if ($maps->count() > 0)

            <x-dasher.table caption="Data Maps Daerah Irigasi" variant="survey" table-id="maps-table" class="survey-table"
                data-survey-table>

                {{-- Kontrol tabel --}}
                <x-slot:controls>

                    <div class="survey-table-toolbar">

                        {{-- Jumlah entri --}}
                        <div
                            class="dasher:flex dasher:items-center dasher:gap-1.5 dasher:text-dashboard-small dasher:text-muted">

                            <label for="maps-page-length">
                                Tampilkan
                                <span class="dasher:sr-only"> entri</span>
                            </label>

                            <x-dasher.select id="maps-page-length" class="dasher:h-11!" aria-controls="maps-table"
                                data-survey-page-length>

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

                            <label for="maps-search" class="dasher:sr-only">
                                Cari daerah irigasi
                            </label>

                            <x-dasher.text-input id="maps-search" type="search" class="dasher:h-11!"
                                placeholder="Cari daerah irigasi..." aria-controls="maps-table" data-survey-search />

                        </div>

                    </div>

                </x-slot:controls>

                {{-- Header tabel --}}
                <x-slot:head>
                    <tr>
                        <th scope="col" data-survey-desktop>No</th>
                        <th scope="col">Daerah Irigasi (DI)</th>
                        <th scope="col" data-survey-desktop>Aksi</th>
                    </tr>
                </x-slot:head>

                {{-- Data tabel --}}
                @foreach ($maps as $map)
                    <tr>

                        {{-- Nomor --}}
                        <td data-survey-desktop class="dasher:tabular-nums">
                            {{ $loop->iteration }}
                        </td>

                        {{-- Nama DI --}}
                        <td data-search="{{ $map->di }}">
                            <span class="dasher:font-semibold dasher:text-heading">
                                {{ $map->di }}
                            </span>
                        </td>

                        {{-- Aksi --}}
                        <td data-survey-desktop>
                            <div class="dasher:flex dasher:items-center dasher:justify-center dasher:gap-3">

                                {{-- Edit --}}
                                <button type="button" class="btn btn-sm btn-outline-warning" title="Edit" data-edit-map
                                    data-id="{{ $map->id }}" data-di="{{ $map->di }}"
                                    data-embed="{{ $map->embed }}">

                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                        fill="currentColor" viewBox="0 0 16 16">
                                        <path
                                            d="M12.146.854a.5.5 0 0 1 .708 0l2.292 2.292a.5.5 0 0 1 0 .708l-9.5 9.5a.5.5 0 0 1-.168.11l-4 1.5a.5.5 0 0 1-.646-.646l1.5-4a.5.5 0 0 1 .11-.168z" />
                                    </svg>
                                </button>
                                {{-- Hapus --}}
                                {{-- <form action="{{ route('maps.destroy', $map->id) }}" method="POST"
                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data {{ $map->di }}?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">

                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                            fill="currentColor" viewBox="0 0 16 16">
                                            <path
                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5m3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0z" />
                                            <path
                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1 0-2h3a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1h3a1 1 0 0 1 1 1M5 4v9a1 1 0 0 0 1 1h5a1 1 0 0 0 1-1V4z" />
                                        </svg>

                                    </button>
                                </form> --}}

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
                        Belum ada data maps.
                    </p>

                    <p class="dasher:mt-1 dasher:text-muted">
                        Data peta daerah irigasi akan ditampilkan di sini.
                    </p>

                </div>
            </x-dasher.card>

        @endif

    </div>

    <dialog id="modalEditMaps" class="color-dialog">

        <form id="formEditMaps" method="POST" data-update-url="{{ route('Edit_maps', ['id' => '__ID__']) }}">

            @csrf

            <div class="color-dialog-content">

                {{-- Header --}}
                <div class="color-dialog-header">
                    <div>
                        <h3 class="color-dialog-title">Edit Data Maps</h3>
                        <p class="color-dialog-description">
                            Perbarui nama daerah irigasi dan kode embed virtual tour.
                        </p>
                    </div>

                    <button type="button" class="color-dialog-close" id="closeEditMaps">
                        &times;
                    </button>
                </div>

                {{-- Body --}}
                <div class="color-dialog-body">

                    <div class="color-field">
                        <label for="editMapsDi">Daerah Irigasi (DI)</label>

                        <input type="text" name="di" id="editMapsDi" placeholder="Masukkan nama daerah irigasi"
                            required>
                    </div>

                    <div class="color-field">
                        <label for="editMapsEmbed">Embed Panoee</label>

                        <textarea name="embed" id="editMapsEmbed" rows="8" placeholder="Tempelkan kode iframe Panoee di sini" required></textarea>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="color-dialog-footer">

                    <button type="button" class="btn-dialog-cancel" id="cancelEditMaps">
                        Batal
                    </button>

                    <button type="submit" class="btn-dialog-save">
                        <i class="bi bi-check-lg"></i>
                        Simpan Perubahan
                    </button>

                </div>

            </div>
        </form>
    </dialog>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const modal = document.getElementById('modalEditMaps');
            const form = document.getElementById('formEditMaps');

            const inputDi = document.getElementById('editMapsDi');
            const inputEmbed = document.getElementById('editMapsEmbed');

            const closeButton = document.getElementById('closeEditMaps');
            const cancelButton = document.getElementById('cancelEditMaps');

            const updateUrl = form.dataset.updateUrl;

            // Membuka dialog dan mengisi data
            document.querySelectorAll('[data-edit-map]').forEach(button => {

                button.addEventListener('click', function() {

                    const id = this.dataset.id;
                    const di = this.dataset.di;
                    const embed = this.dataset.embed;

                    inputDi.value = di || '';
                    inputEmbed.value = embed || '';

                    form.action = updateUrl.replace('__ID__', id);

                    modal.showModal();
                });

            });

            // Menutup dialog
            function closeModal() {
                modal.close();
            }

            closeButton.addEventListener('click', closeModal);
            cancelButton.addEventListener('click', closeModal);

        });
    </script>
@endsection
