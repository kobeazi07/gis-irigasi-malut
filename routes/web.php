<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardStaticController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/pelaporan-kerusakan', [HomeController::class, 'damageReport'])->name('home.pelaporan-kerusakan');
Route::post('/pelaporan-kerusakan', [HomeController::class, 'simpanPelaporanKerusakan'])->name('home.pelaporan-kerusakan.simpan');

Route::name('home.')->withoutMiddleware('web')->controller(HomeController::class)->group(function (): void {
    Route::get('/respons-pelaporan', 'reportResponse')->name('respons-pelaporan');
    Route::get('/login', 'login')->name('login');
    Route::get('/peta', 'peta')->name('peta');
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

Route::get('/arcgis/test-connection', function () {
    $connection = \App\Models\ArcGISConnection::find(1);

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
    '/arcgis/features/survey-points/{objectId}/attachments',
    [DashboardController::class, 'surveyAttachments']
);

Route::get(
    '/arcgis/features/survey-points/{objectId}/attachments/{attachmentId}/image',
    [DashboardController::class, 'surveyAttachmentImage']
);


// survey
Route::get('/survey', [DashboardController::class, 'indexsurvey'])->name('HalamanISurvey');
Route::get('/tambahsurvey', [DashboardController::class, 'haltambahsurvey'])->name('HalamanTambahSurvey');
Route::post('/storesurvey', [DashboardController::class, 'storesurvey'])->name('SimpanSurvey');


Route::get('/shp', [DashboardController::class, 'indexshp'])->name('HalamanSHP');
Route::get('/tambahshp', [DashboardController::class, 'haltambahshp'])->name('HalamanTambahSHP');
