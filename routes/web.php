<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardStaticController;
use App\Http\Controllers\ExportPetaController;
use App\Http\Controllers\Gis\GisLayerController;
use App\Http\Controllers\Gis\GisUploadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PelaporanKerusakanController;
use App\Http\Controllers\SurveiController;
use App\Models\ArcGISConnection;
use App\Models\Survei;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/peta360', [HomeController::class, 'peta360'])->name('Peta360');
Route::controller(PelaporanKerusakanController::class)->name('home.')->group(function (): void {
    Route::get('/pelaporan-kerusakan', 'create')->name('pelaporan-kerusakan');
    Route::post('/pelaporan-kerusakan', 'store')->name('pelaporan-kerusakan.simpan');
    Route::get('/respons-pelaporan', 'respons')->withoutMiddleware('web')->name('respons-pelaporan');
});

Route::middleware('guest:web')->group(function (): void {
    Route::get('/login', [HomeController::class, 'login'])->name('home.login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('home.login.store');
});
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth:web')->name('logout');

Route::name('home.')->withoutMiddleware('web')->controller(HomeController::class)->group(function (): void {
    Route::get('/peta', 'peta')->name('peta');
    Route::post('/export-peta/pdf', [ExportPetaController::class, 'export'])
        ->name('export-peta.pdf');
});

Route::middleware('auth:web')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('HalamanDashboard');
    Route::prefix('dashboard')->name('dashboard.')
        ->controller(DashboardStaticController::class)->group(function (): void {
            Route::get('/ringkasan', 'index')->name('overview');
            Route::get('/dasher-kit', 'dasherKit')->name('dasher-kit');
        });
    Route::get('/dashboard/export/pdf', [
        DashboardController::class,
        'exportPdf',
    ])->name('dashboard.export.pdf');
    Route::get('/dashboard/map', [DashboardController::class, 'map'])->name('HalamanMap');

    Route::get('/arcgis/login', [DashboardController::class, 'login']);
    Route::get('/arcgis/callback', [DashboardController::class, 'callback']);
    Route::get('/arcgis/profile', [DashboardController::class, 'profile']);
    Route::get('/arcgis/layers', [DashboardController::class, 'layers']);
});

Route::get('/arcgis/features', [DashboardController::class, 'features'])
    ->name('arcgis.features');
Route::get('/arcgis/features-irigasi', [
    DashboardController::class,
    'featuresIrigasi',
])->name('arcgis.features-irigasi');
Route::get('/arcgis/features-aha-potensial', [
    DashboardController::class,
    'featuresAhaPotensial',
])->name('arcgis.features-aha-potensial');
Route::get('/arcgis/test-connection', function () {
    $connection = ArcGISConnection::latest('id')->first();

    if (! $connection) {
        return response()->json([
            'status' => false,
            'message' => 'Koneksi belum tersimpan.',
        ], 404);
    }

    try {
        $token = Crypt::decryptString(
            $connection->access_token
        );

        return response()->json([
            'status' => true,
            'username' => $connection->username,
            'token_available' => ! empty($token),
            'expires_at' => $connection->expires_at,
        ]);
    } catch (Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Gagal membaca token.',
        ], 500);
    }
})->middleware('auth:web');
Route::get(
    '/arcgis/test-survey123-token',
    [SurveiController::class, 'testSurvey123Token']
)->middleware('auth:web')->name('arcgis.test-survey123-token');

Route::get(
    '/arcgis/features/survey-points',
    [SurveiController::class, 'surveyPoints']
);

Route::get(
    '/arcgis/features/survey-points/{objectId}/attachments',
    [SurveiController::class, 'surveyAttachments']
);

Route::get(
    '/arcgis/features/survey-points/{objectId}/attachments/{attachmentId}/image',
    [SurveiController::class, 'surveyAttachmentImage']
);


Route::patch('/shp/{gisLayer}/color', [DashboardController::class, 'updateColor'])
    ->name('gis.layers.color.update');
Route::delete('/gis/layers/{gisLayer}', [DashboardController::class, 'destroy'])
    ->name('gis.layers.destroy');
// survey
// Route::get('/survey', [DashboardController::class, 'indexsurvey'])->name('HalamanISurvey');
Route::get('/tambahsurvey', [DashboardController::class, 'haltambahsurvey'])->name('HalamanTambahSurvey');
Route::post('/storesurvey', [DashboardController::class, 'storesurvey'])->name('SimpanSurvey');

Route::prefix('survey')->name('survey.')->middleware('auth:web')->controller(SurveiController::class)->group(function (): void {
    Route::get('/', 'index')->name('index');
    Route::get('/detail/{id}', 'detail')->name('detail');
    Route::get('/detail/{survei}/foto/{kategori}', 'foto')
        ->whereIn('kategori', array_keys(Survei::KATEGORI_FOTO))
        ->name('foto');
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name('store');
    Route::post('/{id}', 'update')->name('update');
    Route::post('/{id}/save', 'save')->name('save');

    Route::post('/{id}/publish', 'publish')->name('publish');
    Route::delete('/{id}', 'delete')->name('delete');
});

Route::get('/shp', [DashboardController::class, 'indexshp'])->middleware('auth:web')->name('HalamanSHP');
Route::get('/tambahshp', [DashboardController::class, 'haltambahshp'])->middleware('auth:web')->name('HalamanTambahSHP');

// laporan
Route::get('/admin_laporan', [DashboardController::class, 'admin_laporan'])->middleware('auth:web')->name('AdminLaporan');
Route::get('/detail_laporan/{id}', [DashboardController::class, 'detail_laporan'])->middleware('auth:web')->name('DetailLaporan');
Route::patch(
    '/admin_laporan/{id}/respons',
    [DashboardController::class, 'respons_laporan']
)->middleware('auth:web')->name('AdminLaporan.Respons');

Route::get('/gis/layers/active', [GisLayerController::class, 'active'])->name('gis.layers.active');
Route::prefix('gis')->middleware('auth:web')->group(function (): void {
    Route::post('/upload', [GisUploadController::class, 'store'])
        ->name('gis.upload');

    Route::get('/layers', [GisLayerController::class, 'index'])
        ->name('gis.layers');

    Route::get('/uploads/{upload}', [GisUploadController::class, 'status'])
        ->name('gis.upload.status');
});

Route::get('/arcgis/features/areal', [DashboardController::class, 'areal']);
Route::get('/arcgis/features/jalan', [DashboardController::class, 'jalan']);
Route::get('/arcgis/features/sungai', [DashboardController::class, 'sungai']);
Route::get('/test-speed', function () {
    return response()->json([
        'status' => 'OK',
        'message' => 'Laravel berjalan normal',
        'time' => now()->toDateTimeString(),
    ]);
});
Route::middleware('auth:web')->group(function () {
    Route::get('/admin_maps', [DashboardController::class, 'admin_maps'])
        ->name('HalamanAdminmaps');

    Route::post('/tambah_maps', [DashboardController::class, 'tambah_maps'])
        ->name('Tambah_maps');

    Route::post('/edit_maps/{id}', [DashboardController::class, 'edit_maps'])
        ->name('Edit_maps');

    Route::delete('/maps/{maps}', [DashboardController::class, 'maps_destroy'])
        ->name('maps.destroy');
});
Route::middleware('auth:web')->group(function () {

    Route::get('/admin_users', [DashboardController::class, 'admin_users'])
        ->name('HalamanAdminUsers');

    Route::get('/tambah_user', [DashboardController::class, 'tambah_user'])
        ->name('TambahUser');

    Route::post('/store_user', [DashboardController::class, 'store_user'])
        ->name('StoreUser');

    Route::get('/edit_user/{id}', [DashboardController::class, 'edit_user'])
        ->name('EditUser');

    Route::put('/update_user/{id}', [DashboardController::class, 'update_user'])
        ->name('UpdateUser');

    Route::delete('/hapus_user/{id}', [DashboardController::class, 'hapus_user'])
        ->name('HapusUser');
});

Route::prefix('p3a')
    ->name('p3a.')
    ->middleware('auth:web')
    ->controller(DashboardController::class)
    ->group(function (): void {

        Route::get('/', 'PAIndex')->name('index');

        Route::get('/tambah', 'PATambah')->name('tambah');
        Route::post('/store', 'PAStore')->name('store');

        Route::get('/edit/{id}', 'PAEdit')->name('edit');
        Route::post('/update/{id}', 'PAUpdate')->name('update');

        Route::delete('/delete/{id}', 'PADelete')->name('delete');
    });
