<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardStaticController;
use App\Http\Controllers\ExportPetaController;
use App\Http\Controllers\HomeStaticController;
use App\Http\Controllers\Gis\GisUploadController;
use App\Http\Controllers\Gis\GisLayerController;

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pelaporan-kerusakan', [HomeController::class, 'damageReport'])->name('home.pelaporan-kerusakan');
Route::post('/pelaporan-kerusakan', [HomeController::class, 'simpanPelaporanKerusakan'])->name('home.pelaporan-kerusakan.simpan');

use Illuminate\Http\Request;

Route::get('/debug-session', function (Request $request) {
    return response()->json([
        'app_key_exists' => !empty(config('app.key')),
        'session_driver' => config('session.driver'),
        'session_started' => $request->hasSession()
            && $request->session()->isStarted(),
        'session_id' => $request->session()->getId(),
        'csrf_token' => csrf_token(),
    ]);
});
Route::name('home.')->withoutMiddleware('web')->controller(HomeController::class)->group(function (): void {
    Route::get('/respons-pelaporan', 'reportResponse')->name('respons-pelaporan');
    Route::get('/login', 'login')->name('login');
    Route::get('/peta', 'peta')->name('peta');
    Route::post('/export-peta/pdf', [ExportPetaController::class, 'export'])
        ->name('export-peta.pdf');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('HalamanDashboard');
Route::prefix('dashboard')->name('dashboard.')->withoutMiddleware('web')
    ->controller(DashboardStaticController::class)->group(function (): void {
        Route::get('/ringkasan', 'index')->name('overview');
        Route::get('/dasher-kit', 'dasherKit')->name('dasher-kit');
    });
Route::get('/dashboard/map', [DashboardController::class, 'map'])->name('HalamanMap');
Route::get('/arcgis/login', [DashboardController::class, 'login']);

Route::get('/arcgis/callback', [DashboardController::class, 'callback']);

Route::get('/arcgis/profile', [DashboardController::class, 'profile']);

Route::get('/arcgis/layers', [DashboardController::class, 'layers']);

Route::get('/arcgis/features', [DashboardController::class, 'features'])
    ->name('arcgis.features');
Route::get('/arcgis/features-irigasi', [
    DashboardController::class,
    'featuresIrigasi'
])->name('arcgis.features-irigasi');
Route::get('/arcgis/features-aha-potensial', [
    DashboardController::class,
    'featuresAhaPotensial'
])->name('arcgis.features-aha-potensial');
Route::get('/arcgis/test-connection', function () {
    $connection = \App\Models\ArcGISConnection::latest('id')->first();

    if (!$connection) {
        return response()->json([
            'status' => false,
            'message' => 'Koneksi belum tersimpan.'
        ], 404);
    }

    try {
        $token = \Illuminate\Support\Facades\Crypt::decryptString(
            $connection->access_token
        );

        return response()->json([
            'status' => true,
            'username' => $connection->username,
            'token_available' => !empty($token),
            'expires_at' => $connection->expires_at,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Gagal membaca token.'
        ], 500);
    }
});
Route::get(
    '/arcgis/test-survey123-token',
    [DashboardController::class, 'testSurvey123Token']
)->name('arcgis.test-survey123-token');
Route::get('/arcgis/features/areal', [DashboardController::class, 'areal']);
Route::get('/arcgis/features/jalan', [DashboardController::class, 'jalan']);
Route::get('/arcgis/features/sungai', [DashboardController::class, 'sungai']);
Route::get(
    '/arcgis/features/survey-points',
    [DashboardController::class, 'surveyPoints']
);


Route::get(
    '/arcgis/features/survey-points/{objectId}/attachments',
    [DashboardController::class, 'surveyAttachments']
);


Route::get(
    '/arcgis/features/survey-points/{objectId}/attachments/{attachmentId}/image',
    [DashboardController::class, 'surveyAttachmentImage']
);

Route::patch('/shp/{gisLayer}/color', [DashboardController::class, 'updateColor'])
    ->name('gis.layers.color.update');
Route::delete('/gis/layers/{gisLayer}', [DashboardController::class, 'destroy'])
    ->name('gis.layers.destroy');
// survey
Route::get('/survey', [DashboardController::class, 'indexsurvey'])->name('HalamanISurvey');
Route::get('/tambahsurvey', [DashboardController::class, 'haltambahsurvey'])->name('HalamanTambahSurvey');
Route::post('/storesurvey', [DashboardController::class, 'storesurvey'])->name('SimpanSurvey');


Route::get('/shp', [DashboardController::class, 'indexshp'])->name('HalamanSHP');
Route::get('/tambahshp', [DashboardController::class, 'haltambahshp'])->name('HalamanTambahSHP');
Route::prefix('gis')->group(function () {

    // Upload GIS
    Route::post('/upload', [GisUploadController::class, 'store'])
        ->name('gis.upload');

    // Daftar seluruh layer
    Route::get('/layers', [GisLayerController::class, 'index'])
        ->name('gis.layers');

    // Daftar layer aktif untuk peta
    Route::get('/layers/active', [GisLayerController::class, 'active'])
        ->name('gis.layers.active');

    // Status proses upload
    Route::get('/uploads/{upload}', [GisUploadController::class, 'status'])
        ->name('gis.upload.status');
});
