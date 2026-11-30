@extends('dashboard.layouts.index')

@section('konten')
    <style>
        .survey-page {
            padding: 20px;
        }

        .survey-page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .survey-page-title {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
            color: #333;
        }

        .survey-page-subtitle {
            margin-top: 5px;
            font-size: 13px;
            color: #888;
        }

        .btn-add-survey {
            display: inline-block;
            padding: 10px 16px;
            background: #2e8730;
            color: #fff;
            border-radius: 5px;
            text-decoration: none;
            font-size: 13px;
            border: none;
        }

        .btn-add-survey:hover {
            background: #246e26;
            color: #fff;
        }

        .survey-table-card {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .survey-table {
            width: 100%;
            border-collapse: collapse;
        }

        .survey-table thead {
            background: #f5f7f5;
        }

        .survey-table th {
            padding: 14px 12px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: #555;
            border-bottom: 1px solid #ddd;
        }

        .survey-table td {
            padding: 14px 12px;
            font-size: 13px;
            color: #555;
            border-bottom: 1px solid #eee;
        }

        .survey-table tbody tr:hover {
            background: #f9fcf9;
        }

        .btn-action {
            padding: 6px 10px;
            border-radius: 4px;
            border: none;
            color: #fff;
            font-size: 12px;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
        }

        .btn-edit {
            background: #2878c7;
        }

        .btn-edit:hover {
            background: #1c5e9e;
            color: #fff;
        }

        .btn-delete {
            background: #dc3545;
        }

        .btn-delete:hover {
            background: #bb2d3b;
            color: #fff;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        @media (max-width: 768px) {
            .survey-page {
                padding: 12px;
            }

            .survey-table-card {
                padding: 12px;
            }

            .survey-page-title {
                font-size: 19px;
            }
        }
    </style>

    <div class="survey-page">

        {{-- HEADER --}}
        <div class="survey-page-header">
            <div>
                <h4 class="survey-page-title">
                    Data Survey Saluran
                </h4>

                <div class="survey-page-subtitle">
                    Daftar file SHP hasil pendataan dan survei kondisi saluran.
                </div>
            </div>

            <a href="{{ route('HalamanTambahSHP') }}" class="btn-add-survey">
                + Tambah File SHP
            </a>
        </div>

        {{-- TABLE --}}
        <div class="container-fluid px-0">

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">Daftar File SHP</h5>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="survey-table">

                            <thead>
                                <tr>
                                    <th width="70">No</th>
                                    <th width="180">Tanggal</th>
                                    <th>Nama File SHP</th>
                                    <th width="150" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                {{-- DATA STATIS --}}
                                <tr>
                                    <td>1</td>
                                    <td>28-11-2026</td>
                                    <td>Data_Saluran_Irigasi.shp</td>
                                    <td class="text-center">
                                        <a href="#" class="btn-action btn-edit">
                                            Edit
                                        </a>

                                        <button type="button" class="btn-action btn-delete">
                                            Delete
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>2</td>
                                    <td>25-11-2026</td>
                                    <td>Data_Bangunan_Irigasi.shp</td>
                                    <td class="text-center">
                                        <a href="#" class="btn-action btn-edit">
                                            Edit
                                        </a>

                                        <button type="button" class="btn-action btn-delete">
                                            Delete
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>3</td>
                                    <td>20-11-2026</td>
                                    <td>Data_Jaringan_Irigasi.shp</td>
                                    <td class="text-center">
                                        <a href="#" class="btn-action btn-edit">
                                            Edit
                                        </a>

                                        <button type="button" class="btn-action btn-delete">
                                            Delete
                                        </button>
                                    </td>
                                </tr>

                                <tr>
                                    <td>4</td>
                                    <td>15-11-2026</td>
                                    <td>Data_Area_Irigasi.shp</td>
                                    <td class="text-center">
                                        <a href="#" class="btn-action btn-edit">
                                            Edit
                                        </a>

                                        <button type="button" class="btn-action btn-delete">
                                            Delete
                                        </button>
                                    </td>
                                </tr>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
