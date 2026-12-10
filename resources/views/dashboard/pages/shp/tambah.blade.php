@extends('dashboard.layouts.index')

@section('konten')
    @include('dashboard.pages.shp.includes.style')

    <div class="upload-page">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                Periksa kembali data upload Anda.
            </div>
        @endif
        <div class="upload-wrapper">

            <div class="upload-card">

                <div class="mb-4">
                    <h4 class="upload-title">Upload File GeoJSON</h4>
                    <p class="upload-subtitle">
                        Silakan pilih file data spasial yang akan diunggah.
                    </p>
                </div>

                <form action="{{ route('gis.upload') }}" method="POST" enctype="multipart/form-data">

                    @csrf

                    {{-- TANGGAL --}}
                    {{-- <div class="mb-4">
                        <label class="form-label">Tanggal Upload</label>

                        <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div> --}}

                    <div class="mb-4">
                        <label class="form-label">Kategori Data</label>

                        <select name="category" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            <option value="fungsional">Fungsional</option>
                            <option value="potensial">Potensial</option>
                            <option value="saluran">Saluran</option>
                            <option value="baku">Baku</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Daerah Irigasi</label>
                        <select name="irrigation_area" class="form-control" required>
                            <option value="">Pilih Kawasan</option>
                            <option value="aha">Aha</option>
                            <option value="gane-timur">Gane Timur</option>
                            <option value="wayamli">Wayamli</option>
                        </select>
                    </div>


                    {{-- UPLOAD FILE --}}
                    <div class="mb-4">
                        <label class="form-label">Pilih File GeoJSON</label>

                        <label for="file_geojson" class="upload-dropzone w-100">

                            <div class="upload-icon">
                                <i class="ti ti-cloud-upload"></i>
                            </div>

                            <h6>Klik untuk memilih file</h6>

                            <p>Upload file data spasial dalam format GeoJSON</p>
                            <p class="mt-1">Format yang didukung: .geojson atau .json</p>

                            <div id="fileName" class="file-name"></div>

                            <input type="file" id="file_geojson" name="file_geojson" class="d-none"
                                accept=".geojson,.json" required>

                        </label>

                        @error('file_geojson')
                            <small class="text-danger d-block mt-2">{{ $message }}</small>
                        @enderror
                    </div>


                    {{-- BUTTON --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ url()->previous() }}" class="btn-cancel">
                            Batal
                        </a>

                        <button type="submit" class="btn-submit">
                            <i class="ti ti-upload me-1"></i>
                            Submit Upload
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <script>
        document.getElementById('file_geojson').addEventListener('change', function() {
            const fileName = document.getElementById('fileName');

            if (this.files.length > 0) {
                fileName.textContent = 'File dipilih: ' + this.files[0].name;
            } else {
                fileName.textContent = '';
            }
        });
    </script>
@endsection
