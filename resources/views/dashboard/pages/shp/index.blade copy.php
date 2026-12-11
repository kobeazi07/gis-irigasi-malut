{{-- @extends('dashboard.layouts.index')

@section('konten') --}}
@extends('dashboard-static.layout')

@section('title', 'Dashboard Data Irigasi')

@section('content')
    @php
        $metrics = [
            ['Luas Baku', 'Hektare (Ha)', 'orders'],
            ['Luas Potensial', 'Hektare (Ha)', 'revenue'],
            ['Luas Fungsional', 'Hektare (Ha)', 'conversion'],
            ['Jumlah Daerah Irigasi', 'Daerah Irigasi', 'orders'],
        ];
        $conditions = [
            ['Baik', 0, 73, 'success'],
            ['Rusak Ringan', 45, 18, 'warning'],
            ['Rusak Berat', 20, 9, 'danger'],
        ];
        $coverageCounts = [
            ['Total DI', 'dasher:text-heading'],
            ['Sudah Terdata', 'dasher:text-success-text'],
            ['Belum Terdata', 'dasher:text-danger-text'],
        ];
        $p3aStatuses = [
            ['P3A Aktif', '0 DI', 'success', 'dasher:bg-success-subtle dasher:text-success-text'],
            ['P3A Tidak Aktif', '0 DI', 'warning', 'dasher:bg-warning-subtle dasher:text-warning-text'],
            ['Belum Terdata', '0DI', 'secondary', 'dasher:bg-secondary-subtle dasher:text-secondary-text'],
        ];
    @endphp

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
            <!-- row -->
            <div class="row g-6 mb-6">
                <div class="col-xl-8">
                    <!-- card -->
                    <div class="card card-lg">
                        <!-- card header -->
                        <div class="card-header border-bottom-0">
                            <div>
                                <h5 class="mb-0">Orders</h5>
                            </div>
                        </div>
                        <!-- table -->
                        <div class="table-responsive">
                            <table class="table text-nowrap mb-0 table-centered table-hover">
                                <thead>
                                    <tr>
                                        <th>Order ID</th>
                                        <th>Amount</th>
                                        <th>Shipping Method</th>
                                        <th>Delivery Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#DU005</td>
                                        <td>$150</td>
                                        <td>Standard</td>
                                        <td>Jan 20, 2025</td>
                                        <td><span class="badge text-info-emphasis bg-info-subtle">Shipped</span></td>
                                        <td><a href="#!" class="btn btn-white btn-sm">View</a></td>
                                    </tr>
                                    <tr>
                                        <td>#DU004</td>
                                        <td>$200</td>
                                        <td>Express</td>
                                        <td>Jan 22, 2025</td>
                                        <td><span class="badge text-warning-emphasis bg-warning-subtle">Pending</span></td>
                                        <td><a href="#!" class="btn btn-white btn-sm">View</a></td>
                                    </tr>
                                    <tr>
                                        <td>#DU003</td>
                                        <td>$300</td>
                                        <td>Overnight</td>
                                        <td>Jan 18, 2025</td>
                                        <td><span class="badge text-danger-emphasis bg-danger-subtle">Cancel</span></td>
                                        <td><a href="#!" class="btn btn-white btn-sm">View</a></td>
                                    </tr>
                                    <tr>
                                        <td>#DU002</td>
                                        <td>$560</td>
                                        <td>Overnight</td>
                                        <td>Jan 13, 2025</td>
                                        <td><span class="badge text-success-emphasis bg-success-subtle">Completed</span>
                                        </td>
                                        <td><a href="#!" class="btn btn-white btn-sm">View</a></td>
                                    </tr>
                                    <tr>
                                        <td>#DU002</td>
                                        <td>$560</td>
                                        <td>Overnight</td>
                                        <td>Jan 11, 2025</td>
                                        <td><span class="badge text-success-emphasis bg-success-subtle">Completed</span>
                                        </td>
                                        <td><a href="#!" class="btn btn-white btn-sm">View</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-xl-4">
                    <!-- card -->
                    <div class="card card-lg">
                        <!--  card body -->
                        <div class="card-body">
                            <!-- heading -->
                            <h5 class="mb-6">Revenue by Location</h5>
                            <div id="map-world" style="width: 100%; height: 250px"></div>
                            <div class="d-flex flex-column gap-2">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>United States</span>
                                        <span>$22,120</span>
                                    </div>
                                    <div class="progress mt-1" style="height: 6px">
                                        <div class="progress-bar" role="progressbar" aria-label="Example 1px high"
                                            style="width: 45%" aria-valuenow="45" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>India</span>
                                        <span>$12,756</span>
                                    </div>
                                    <div class="progress mt-1" style="height: 6px">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            aria-label="Example 1px high" style="width: 25%" aria-valuenow="25"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>United Kingdom</span>
                                        <span>$8,864</span>
                                    </div>
                                    <div class="progress mt-1" style="height: 6px">
                                        <div class="progress-bar bg-info" role="progressbar" aria-label="Example 1px high"
                                            style="width: 38%" aria-valuenow="38" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Sweden</span>
                                        <span>$6,124</span>
                                    </div>
                                    <div class="progress mt-1" style="height: 6px">
                                        <div class="progress-bar bg-warning" role="progressbar"
                                            aria-label="Example 1px high" style="width: 18%" aria-valuenow="18"
                                            aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
