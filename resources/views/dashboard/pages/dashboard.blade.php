@extends('dashboard.layouts.index')

@section('konten')
    <div class="container-fluid p-5">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold mb-1">Dashboard Data Irigasi</h4>
                <p class="text-muted mb-0">
                    Ringkasan kondisi dan pengelolaan daerah irigasi
                </p>
            </div>
            <span class="badge bg-success">Data Statis</span>
        </div>

        {{-- RINGKASAN LUAS --}}
        <div class="row g-3 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">Luas Baku</p>
                        <h3 class="fw-bold text-primary">12.500</h3>
                        <small class="text-muted">Hektare (Ha)</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">Luas Potensial</p>
                        <h3 class="fw-bold text-success">10.250</h3>
                        <small class="text-muted">Hektare (Ha)</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">Luas Fungsional</p>
                        <h3 class="fw-bold text-warning">8.750</h3>
                        <small class="text-muted">Hektare (Ha)</small>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <p class="text-muted mb-1">Jumlah Daerah Irigasi</p>
                        <h3 class="fw-bold text-info">35</h3>
                        <small class="text-muted">Daerah Irigasi</small>
                    </div>
                </div>
            </div>

        </div>

        <div class="row g-3 mb-4">

            {{-- ASET --}}
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">Jumlah Aset Irigasi</h6>
                    </div>
                    <div class="card-body">

                        <div class="row g-3">
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted">Bangunan</small>
                                    <h3 class="fw-bold mb-1">245</h3>
                                    <span class="badge bg-success">180 Baik</span>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <small class="text-muted">Saluran</small>
                                    <h3 class="fw-bold mb-1">128</h3>
                                    <span class="badge bg-warning text-dark">
                                        32 Perlu Perbaikan
                                    </span>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h6 class="fw-semibold mb-3">Kondisi Aset</h6>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small>Baik</small>
                                <small>180</small>
                            </div>
                            <div class="progress" style="height: 9px">
                                <div class="progress-bar bg-success" style="width: 73%"></div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <small>Rusak Ringan</small>
                                <small>45</small>
                            </div>
                            <div class="progress" style="height: 9px">
                                <div class="progress-bar bg-warning" style="width: 18%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="d-flex justify-content-between mb-1">
                                <small>Rusak Berat</small>
                                <small>20</small>
                            </div>
                            <div class="progress" style="height: 9px">
                                <div class="progress-bar bg-danger" style="width: 9%"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- CAKUPAN DATA --}}
            <div class="col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">Cakupan Data</h6>
                    </div>
                    <div class="card-body text-center">

                        <div class="py-3">
                            <h1 class="display-4 fw-bold text-success">85%</h1>
                            <p class="text-muted">Kelengkapan Data Irigasi</p>
                        </div>

                        <div class="progress mb-3" style="height: 14px">
                            <div class="progress-bar bg-success" style="width: 85%"></div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-4">
                                <h5 class="fw-bold">35</h5>
                                <small class="text-muted">Total DI</small>
                            </div>
                            <div class="col-4">
                                <h5 class="fw-bold text-success">30</h5>
                                <small class="text-muted">Sudah Terdata</small>
                            </div>
                            <div class="col-4">
                                <h5 class="fw-bold text-danger">5</h5>
                                <small class="text-muted">Belum Terdata</small>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- STATUS P3A --}}
        <div class="row g-3 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">Status P3A per Daerah Irigasi</h6>
                    </div>

                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-4">
                                <div class="p-3 rounded bg-success bg-opacity-10">
                                    <small class="text-muted">P3A Aktif</small>
                                    <h3 class="fw-bold text-success mb-0">22 DI</h3>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="p-3 rounded bg-warning bg-opacity-10">
                                    <small class="text-muted">P3A Tidak Aktif</small>
                                    <h3 class="fw-bold text-warning mb-0">8 DI</h3>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="p-3 rounded bg-secondary bg-opacity-10">
                                    <small class="text-muted">Belum Terdata</small>
                                    <h3 class="fw-bold text-secondary mb-0">5 DI</h3>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL DAERAH IRIGASI --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Ringkasan Data per Daerah Irigasi</h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Daerah Irigasi</th>
                                <th>Luas Fungsional</th>
                                <th>Jumlah Aset</th>
                                <th>Status P3A</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>DI Sungai Raya</td>
                                <td>2.500 Ha</td>
                                <td>45</td>
                                <td><span class="badge bg-success">Aktif</span></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>DI Anjongan</td>
                                <td>1.750 Ha</td>
                                <td>32</td>
                                <td><span class="badge bg-success">Aktif</span></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>DI Mempawah</td>
                                <td>1.250 Ha</td>
                                <td>28</td>
                                <td><span class="badge bg-warning text-dark">Tidak Aktif</span></td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>DI Rasau Jaya</td>
                                <td>950 Ha</td>
                                <td>20</td>
                                <td><span class="badge bg-secondary">Belum Terdata</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection
