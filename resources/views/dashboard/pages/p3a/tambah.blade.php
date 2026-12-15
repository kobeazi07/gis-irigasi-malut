@extends('dashboard-static.layout')

@section('title', 'Tambah Data P3A')

@section('content')
    <div class="dasher:grid dasher:gap-5">

        <x-dasher.breadcrumb :items="[['label' => 'Manajemen Data P3A', 'url' => route('p3a.index')], ['label' => 'Tambah P3A']]" />

        <header>
            <h1 class="dasher:text-dashboard-title dasher:font-bold dasher:text-heading dasher:md:text-[2rem]/[1.35]">
                Tambah Data P3A
            </h1>
            <p class="dasher:mt-1 dasher:text-dashboard-label dasher:text-muted">
                Lengkapi informasi Perkumpulan Petani Pemakai Air.
            </p>
        </header>

        @if ($errors->any())
            <x-dasher.card>
                <div class="dasher:text-sm dasher:text-red-600">
                    <p class="dasher:font-semibold">Terdapat kesalahan pada pengisian form:</p>
                    <ul class="dasher:mt-2 dasher:list-disc dasher:pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </x-dasher.card>
        @endif

        <form action="{{ route('p3a.store') }}" method="POST">
            @csrf

            <x-dasher.card>
                <div class="dasher:grid dasher:gap-6">

                    {{-- Identitas P3A --}}
                    <div>
                        <h2 class="dasher:font-bold dasher:text-heading">
                            Identitas P3A
                        </h2>
                        <p class="dasher:mt-1 dasher:text-sm dasher:text-muted">
                            Informasi dasar pembentukan kelompok P3A.
                        </p>
                    </div>

                    <div class="dasher:grid dasher:grid-cols-1 dasher:gap-4 dasher:md:grid-cols-2">

                        <div class="dasher:grid dasher:gap-2">
                            <label for="nama_p3a" class="dasher:text-sm dasher:font-medium dasher:text-heading">
                                Nama P3A <span class="dasher:text-red-500">*</span>
                            </label>
                            <input type="text" id="nama_p3a" name="nama_p3a" value="{{ old('nama_p3a') }}"
                                placeholder="Masukkan nama P3A" required
                                class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                        </div>

                        <div class="dasher:grid dasher:gap-2">
                            <label for="tanggal_pembentukan" class="dasher:text-sm dasher:font-medium dasher:text-heading">
                                Tanggal Pembentukan
                            </label>
                            <input type="date" id="tanggal_pembentukan" name="tanggal_pembentukan"
                                value="{{ old('tanggal_pembentukan') }}"
                                class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                        </div>

                    </div>

                    <div class="dasher:border-t dasher:border-control-border"></div>

                    {{-- Wilayah --}}
                    <div>
                        <h2 class="dasher:font-bold dasher:text-heading">
                            Wilayah Administratif
                        </h2>
                        <p class="dasher:mt-1 dasher:text-sm dasher:text-muted">
                            Lokasi dan wilayah administrasi P3A.
                        </p>
                    </div>

                    <div class="dasher:grid dasher:grid-cols-1 dasher:gap-4 dasher:md:grid-cols-2">

                        <div class="dasher:grid dasher:gap-2">
                            <label for="desa" class="dasher:text-sm dasher:font-medium dasher:text-heading">Desa</label>
                            <input type="text" id="desa" name="desa" value="{{ old('desa') }}"
                                placeholder="Masukkan nama desa"
                                class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                        </div>

                        <div class="dasher:grid dasher:gap-2">
                            <label for="kecamatan"
                                class="dasher:text-sm dasher:font-medium dasher:text-heading">Kecamatan</label>
                            <input type="text" id="kecamatan" name="kecamatan" value="{{ old('kecamatan') }}"
                                placeholder="Masukkan nama kecamatan"
                                class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                        </div>

                        <div class="dasher:grid dasher:gap-2">
                            <label for="kabupaten"
                                class="dasher:text-sm dasher:font-medium dasher:text-heading">Kabupaten</label>
                            <input type="text" id="kabupaten" name="kabupaten" value="{{ old('kabupaten') }}"
                                placeholder="Masukkan nama kabupaten"
                                class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                        </div>

                        <div class="dasher:grid dasher:gap-2">
                            <label for="provinsi"
                                class="dasher:text-sm dasher:font-medium dasher:text-heading">Provinsi</label>
                            <input type="text" id="provinsi" name="provinsi"
                                value="{{ old('provinsi', 'Maluku Utara') }}" placeholder="Masukkan nama provinsi"
                                class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                        </div>

                    </div>

                    <div class="dasher:border-t dasher:border-control-border"></div>

                    {{-- Layanan Irigasi --}}
                    <div>
                        <h2 class="dasher:font-bold dasher:text-heading">
                            Layanan Irigasi
                        </h2>
                        <p class="dasher:mt-1 dasher:text-sm dasher:text-muted">
                            Informasi luas wilayah layanan irigasi P3A.
                        </p>
                    </div>

                    <div class="dasher:grid dasher:gap-2">
                        <label for="luas_layanan_irigasi" class="dasher:text-sm dasher:font-medium dasher:text-heading">
                            Luas Layanan Irigasi (Ha)
                        </label>
                        <input type="number" id="luas_layanan_irigasi" name="luas_layanan_irigasi"
                            value="{{ old('luas_layanan_irigasi') }}" min="0" step="0.01"
                            placeholder="Contoh: 100"
                            class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                    </div>

                    <div class="dasher:border-t dasher:border-control-border"></div>

                    {{-- Ketua P3A --}}
                    <div>
                        <h2 class="dasher:font-bold dasher:text-heading">
                            Informasi Ketua P3A
                        </h2>
                        <p class="dasher:mt-1 dasher:text-sm dasher:text-muted">
                            Identitas dan kontak ketua P3A.
                        </p>
                    </div>

                    <div class="dasher:grid dasher:grid-cols-1 dasher:gap-4 dasher:md:grid-cols-2">

                        <div class="dasher:grid dasher:gap-2">
                            <label for="nama_ketua" class="dasher:text-sm dasher:font-medium dasher:text-heading">
                                Nama Ketua
                            </label>
                            <input type="text" id="nama_ketua" name="nama_ketua" value="{{ old('nama_ketua') }}"
                                placeholder="Masukkan nama ketua"
                                class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                        </div>

                        <div class="dasher:grid dasher:gap-2">
                            <label for="nik" class="dasher:text-sm dasher:font-medium dasher:text-heading">
                                NIK
                            </label>
                            <input type="text" id="nik" name="nik" value="{{ old('nik') }}"
                                maxlength="16" inputmode="numeric" placeholder="Masukkan 16 digit NIK"
                                class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                        </div>

                        <div class="dasher:grid dasher:gap-2 dasher:md:col-span-2">
                            <label for="no_hp" class="dasher:text-sm dasher:font-medium dasher:text-heading">
                                Nomor HP
                            </label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                                placeholder="Contoh: 081234567890"
                                class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">
                        </div>

                    </div>

                    <div class="dasher:border-t dasher:border-control-border"></div>

                    {{-- Informasi Tambahan --}}
                    <div class="dasher:grid dasher:gap-2">
                        <label for="informasi_tambahan" class="dasher:text-sm dasher:font-medium dasher:text-heading">
                            Informasi Tambahan
                        </label>
                        <textarea id="informasi_tambahan" name="informasi_tambahan" rows="4"
                            placeholder="Masukkan informasi tambahan jika ada..."
                            class="dasher:w-full dasher:rounded-lg dasher:border dasher:border-control-border dasher:px-3 dasher:py-2 dasher:text-sm">{{ old('informasi_tambahan') }}</textarea>
                    </div>

                    {{-- Tombol --}}
                    <div class="dasher:flex dasher:flex-wrap dasher:justify-end dasher:gap-3">
                        <x-dasher.button variant="secondary" :href="route('p3a.index')">
                            Batal
                        </x-dasher.button>

                        <x-dasher.button variant="primary" type="submit">
                            Simpan Data P3A
                        </x-dasher.button>
                    </div>

                </div>
            </x-dasher.card>
        </form>

    </div>
@endsection
