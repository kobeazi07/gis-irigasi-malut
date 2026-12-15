@extends('dashboard-static.layout')

@section('title', 'Upload Data SHP')

@section('content')
    @include('dashboard.pages.shp.includes.style')

    <div class="upload-page">

        {{-- HEADER --}}
        <div class="upload-header">
            <div>
                <div class="upload-breadcrumb">
                    Manajemen SHP <span>/</span> Upload Data
                </div>
                <h4>Upload Data Spasial</h4>
                <p>Tambahkan data spasial GeoJSON untuk kebutuhan pemetaan daerah irigasi.</p>
            </div>

            <a href="{{ url()->previous() }}" class="upload-back">
                <i class="ti ti-arrow-left"></i>
                Kembali
            </a>
        </div>

        {{-- NOTIFICATION --}}
        @if (session('success'))
            <div class="upload-alert upload-alert-success">
                <i class="ti ti-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="upload-alert upload-alert-danger">
                <i class="ti ti-alert-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="upload-alert upload-alert-danger">
                <i class="ti ti-alert-triangle"></i>
                <span>Periksa kembali data upload Anda. Terdapat data yang belum sesuai.</span>
            </div>
        @endif

        <div class="upload-wrapper">

            <div class="upload-card">

                {{-- CARD HEADER --}}
                <div class="upload-card-header">
                    <div class="upload-heading-icon">
                        <i class="ti ti-cloud-upload"></i>
                    </div>

                    <div>
                        <h5>Form Upload GeoJSON</h5>
                        <p>Lengkapi informasi berikut sebelum mengunggah file.</p>
                    </div>
                </div>

                <div class="upload-card-body">

                    <form action="{{ route('gis.upload') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- KATEGORI --}}
                        <div class="upload-form-group">
                            <label for="category" class="upload-label">
                                Kategori Data <span>*</span>
                            </label>

                            <select name="category" id="category" class="upload-control" required>
                                <option value="">Pilih Kategori</option>
                                <option value="fungsional" {{ old('category') == 'fungsional' ? 'selected' : '' }}>
                                    Fungsional
                                </option>
                                <option value="potensial" {{ old('category') == 'potensial' ? 'selected' : '' }}>
                                    Potensial
                                </option>
                                <option value="saluran" {{ old('category') == 'saluran' ? 'selected' : '' }}>
                                    Saluran
                                </option>
                                <option value="baku" {{ old('category') == 'baku' ? 'selected' : '' }}>
                                    Baku
                                </option>
                            </select>

                            @error('category')
                                <small class="upload-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- DAERAH IRIGASI --}}
                        <div class="upload-form-group">
                            <label for="irrigation_area" class="upload-label">
                                Daerah Irigasi <span>*</span>
                            </label>

                            <select name="irrigation_area" id="irrigation_area" class="upload-control" required>
                                <option value="">Pilih Daerah Irigasi</option>
                                <option value="aha" {{ old('irrigation_area') == 'aha' ? 'selected' : '' }}>
                                    Aha
                                </option>
                                <option value="gane-timur" {{ old('irrigation_area') == 'gane-timur' ? 'selected' : '' }}>
                                    Gane Timur
                                </option>
                                <option value="wayamli" {{ old('irrigation_area') == 'wayamli' ? 'selected' : '' }}>
                                    Wayamli
                                </option>
                            </select>

                            @error('irrigation_area')
                                <small class="upload-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- DAERAH IRIGASI --}}
                        <div class="upload-form-group">
                            <label for="jenis_data" class="upload-label">
                                Jenis Data <span>*</span>
                            </label>

                            <select name="jenis_data" id="jenis_data" class="upload-control" required>
                                <option value="">Pilih Jenis Data</option>
                                <option value="Awal" {{ old('jenis_data') == 'Awal' ? 'selected' : '' }}>
                                    Awal
                                </option>
                                <option value="Baru" {{ old('jenis_data') == 'Baru' ? 'selected' : '' }}>
                                    Baru
                                </option>

                            </select>

                            @error('jenis_data')
                                <small class="upload-error">{{ $message }}</small>
                            @enderror
                        </div>


                        {{-- UPLOAD FILE --}}
                        <div class="upload-form-group">
                            <label class="upload-label">
                                File GeoJSON <span>*</span>
                            </label>

                            <label for="file_geojson" class="upload-dropzone" id="uploadDropzone">

                                <div class="upload-icon">
                                    <i class="ti ti-cloud-upload"></i>
                                </div>

                                <h6 id="uploadText">Pilih file GeoJSON</h6>

                                <p id="uploadDescription">
                                    Klik area ini untuk memilih file dari perangkat Anda
                                </p>

                                <div class="upload-format">
                                    <i class="ti ti-file-code"></i>
                                    Format yang didukung: .geojson dan .json
                                </div>

                                <div id="fileName" class="upload-file-name"></div>

                                <input type="file" id="file_geojson" name="file_geojson" accept=".geojson,.json" hidden
                                    required>
                            </label>

                            @error('file_geojson')
                                <small class="upload-error">{{ $message }}</small>
                            @enderror
                        </div>

                        {{-- FOOTER BUTTON --}}
                        <div class="upload-form-footer">
                            <a href="{{ url()->previous() }}" class="upload-btn-cancel">
                                Batal
                            </a>

                            <button type="submit" class="upload-btn-submit">
                                <i class="ti ti-upload"></i>
                                Upload Data
                            </button>
                        </div>

                    </form>

                </div>
            </div>

            {{-- INFORMATION --}}
            <div class="upload-info">
                <div class="upload-info-icon">
                    <i class="ti ti-info-circle"></i>
                </div>
                <div>
                    <strong>Informasi Upload</strong>
                    <p>
                        Pastikan file GeoJSON yang diunggah memiliki struktur data spasial
                        yang valid dan sesuai dengan kategori serta daerah irigasi yang dipilih.
                    </p>
                </div>
            </div>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('file_geojson');
            const fileName = document.getElementById('fileName');
            const dropzone = document.getElementById('uploadDropzone');
            const uploadText = document.getElementById('uploadText');
            const uploadDescription = document.getElementById('uploadDescription');

            if (!fileInput) return;

            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    const file = this.files[0];

                    fileName.innerHTML = `
                        <i class="ti ti-file-check"></i>
                        ${file.name}
                    `;

                    uploadText.textContent = 'File berhasil dipilih';
                    uploadDescription.textContent = 'Klik kembali jika ingin mengganti file';
                    dropzone.classList.add('has-file');
                } else {
                    fileName.textContent = '';
                    uploadText.textContent = 'Pilih file GeoJSON';
                    uploadDescription.textContent =
                        'Klik area ini untuk memilih file dari perangkat Anda';
                    dropzone.classList.remove('has-file');
                }
            });
        });
    </script>
@endsection
