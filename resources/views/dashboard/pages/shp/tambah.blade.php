@extends('dashboard.layouts.index')

@section('konten')
    <style>
        .upload-page {
            padding: 25px;
        }

        .upload-wrapper {
            max-width: 750px;
            margin: 20px auto;
        }

        .upload-card {
            background: #fff;
            border: 1px solid #eaeaea;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.04);
        }

        .upload-title {
            font-size: 21px;
            font-weight: 600;
            color: #333;
            margin-bottom: 7px;
        }

        .upload-subtitle {
            font-size: 13px;
            color: #888;
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 9px;
        }

        .form-control {
            min-height: 45px;
            font-size: 13px;
            border-radius: 6px;
            border: 1px solid #ddd;
            padding: 10px 13px;
        }

        .form-control:focus {
            border-color: #2e8730;
            box-shadow: 0 0 0 3px rgba(46, 135, 48, 0.10);
        }

        .upload-dropzone {
            position: relative;
            border: 2px dashed #cfdccf;
            background: #f9fcf9;
            border-radius: 10px;
            padding: 35px 20px;
            text-align: center;
            cursor: pointer;
            transition: .2s ease;
        }

        .upload-dropzone:hover {
            border-color: #2e8730;
            background: #f2f9f2;
        }

        .upload-icon {
            width: 55px;
            height: 55px;
            background: #e7f3e7;
            color: #2e8730;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            font-size: 25px;
        }

        .upload-dropzone h6 {
            font-size: 14px;
            font-weight: 600;
            color: #444;
            margin-bottom: 7px;
        }

        .upload-dropzone p {
            font-size: 12px;
            color: #999;
            margin-bottom: 0;
        }

        .file-name {
            margin-top: 12px;
            font-size: 12px;
            color: #2e8730;
            font-weight: 600;
            word-break: break-all;
        }

        .btn-submit {
            background: #2e8730;
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 11px 25px;
            font-size: 13px;
            font-weight: 600;
            transition: .2s;
        }

        .btn-submit:hover {
            background: #246e26;
            color: #fff;
        }

        .btn-cancel {
            background: #f1f1f1;
            color: #555;
            border-radius: 6px;
            padding: 11px 22px;
            font-size: 13px;
            text-decoration: none;
        }

        .btn-cancel:hover {
            background: #e5e5e5;
            color: #333;
        }

        @media(max-width: 768px) {
            .upload-page {
                padding: 12px;
            }

            .upload-card {
                padding: 20px;
            }
        }
    </style>

    <div class="upload-page">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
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
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Daerah Irigasi</label>

                        <input type="text" name="irrigation_area" class="form-control" placeholder="Contoh: Aha"
                            required>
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
