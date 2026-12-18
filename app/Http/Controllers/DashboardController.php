<?php

namespace App\Http\Controllers;

use App\Models\ArcGISConnection;
use App\Models\GisLayer;
use App\Models\Maps;
use App\Models\LaporanKerusakan;
use App\Models\User;
use App\Models\P3A;
use Illuminate\Support\Facades\Hash;
use App\Models\DetailSaluranLaporanKerusakan;
use Illuminate\Support\Facades\DB;
use App\Models\FotoLaporanKerusakan;
use App\Services\ArcGIS\ArcGISAuthService;
use App\Services\Gis\IrrigationDashboardService;
use App\Services\ArcGIS\Survey123Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Enum\StatusLaporanKerusakan;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;


class DashboardController extends Controller
{
    public function __construct(private readonly ArcGISAuthService $arcgisAuth) {}




    public function index(
        Request $request,
        IrrigationDashboardService $irrigationDashboard,
        Survey123Service $surveyService
    ): \Illuminate\Contracts\View\View {

        // ==========================================
        // 1. JENIS DATA DASHBOARD
        // ==========================================

        $jenisData = ucfirst(
            strtolower($request->query('jenis_data', 'Baru'))
        );

        if (!in_array($jenisData, ['Baru', 'Awal'], true)) {
            $jenisData = 'Baru';
        }

        // ==========================================
        // 2. DATA DASHBOARD GIS
        // Filter berdasarkan gis_layers.jenis_data
        // ==========================================

        $dashboard = $irrigationDashboard->getDashboardData(
            $jenisData
        );

        // ==========================================
        // 3. STATISTIK P3A
        // ==========================================

        $p3a = P3A::query()->get();

        $p3aSummary = [
            'total' => $p3a->count(),

            'total_luas' => (float) $p3a->sum('luas_layanan_irigasi'),

            'total_desa' => $p3a
                ->pluck('desa')
                ->filter(fn($value) => trim((string) $value) !== '')
                ->map(fn($value) => strtolower(trim($value)))
                ->unique()
                ->count(),

            'total_kecamatan' => $p3a
                ->pluck('kecamatan')
                ->filter(fn($value) => trim((string) $value) !== '')
                ->map(fn($value) => strtolower(trim($value)))
                ->unique()
                ->count(),
        ];

        // ==========================================
        // 4. DEFINISI JENIS BANGUNAN
        // ==========================================

        $buildingTypeDefinitions = [
            'bangunan utama' => 'Bangunan Utama',
            'bangunan irigasi' => 'Bangunan Irigasi',
        ];

        // ==========================================
        // 5. DEFINISI KONDISI BANGUNAN
        // ==========================================

        $conditionDefinitions = [
            'baik' => [
                'label' => 'Baik',
                'tone' => 'success',
            ],
            'rusak ringan' => [
                'label' => 'Rusak Ringan',
                'tone' => 'primary',
            ],
            'rusak sedang' => [
                'label' => 'Rusak Sedang',
                'tone' => 'warning',
            ],
            'rusak berat' => [
                'label' => 'Rusak Berat',
                'tone' => 'danger',
            ],
        ];

        // ==========================================
        // 6. INISIALISASI STATISTIK SURVEY123
        // ==========================================

        $surveyError = null;

        $surveySummary = [
            'total' => 0,
            'by_type' => array_fill_keys(
                array_keys($buildingTypeDefinitions),
                0
            ),
            'by_condition' => array_fill_keys(
                array_keys($conditionDefinitions),
                0
            ),
        ];

        try {

            /*
         * Cache bersama untuk kedua tab karena saat ini
         * Survey123 belum diketahui memiliki atribut
         * pembeda Data Baru dan Data Awal.
         */

            $surveySummary = Cache::remember(
                'dashboard_survey_summary_v2',
                now()->addMinutes(5),

                function () use (
                    $surveyService,
                    $buildingTypeDefinitions,
                    $conditionDefinitions
                ) {

                    // ----------------------------------
                    // A. TOTAL BANGUNAN
                    // ----------------------------------

                    $totalResponse = $surveyService->getSurveys([
                        'where' => '1=1',
                        'returnCountOnly' => 'true',
                        'returnGeometry' => 'false',
                    ]);

                    $total = (int) ($totalResponse['count'] ?? 0);

                    // ----------------------------------
                    // B. REKAP JENIS BANGUNAN
                    // ----------------------------------

                    $typeResponse = $surveyService->getSurveys([
                        'where' => '1=1',
                        'outStatistics' => json_encode([
                            [
                                'statisticType' => 'count',
                                'onStatisticField' => 'objectid',
                                'outStatisticFieldName' => 'total',
                            ],
                        ]),
                        'groupByFieldsForStatistics' => 'jenis_bangunan',
                        'returnGeometry' => 'false',
                        'orderByFields' => 'jenis_bangunan ASC',
                    ]);

                    $typeCounts = array_fill_keys(
                        array_keys($buildingTypeDefinitions),
                        0
                    );

                    foreach ($typeResponse['features'] ?? [] as $feature) {

                        $attributes = $feature['attributes'] ?? [];

                        $type = strtolower(trim(
                            (string) ($attributes['jenis_bangunan'] ?? '')
                        ));

                        if (array_key_exists($type, $typeCounts)) {
                            $typeCounts[$type] += (int) (
                                $attributes['total'] ?? 0
                            );
                        }
                    }

                    // ----------------------------------
                    // C. REKAP KONDISI BANGUNAN
                    // ----------------------------------

                    $conditionResponse = $surveyService->getSurveys([
                        'where' => '1=1',
                        'outStatistics' => json_encode([
                            [
                                'statisticType' => 'count',
                                'onStatisticField' => 'objectid',
                                'outStatisticFieldName' => 'total',
                            ],
                        ]),
                        'groupByFieldsForStatistics' => 'kondisi_bangunan',
                        'returnGeometry' => 'false',
                        'orderByFields' => 'kondisi_bangunan ASC',
                    ]);

                    $conditionCounts = array_fill_keys(
                        array_keys($conditionDefinitions),
                        0
                    );

                    foreach ($conditionResponse['features'] ?? [] as $feature) {

                        $attributes = $feature['attributes'] ?? [];

                        $condition = strtolower(trim(
                            (string) ($attributes['kondisi_bangunan'] ?? '')
                        ));

                        if (array_key_exists($condition, $conditionCounts)) {
                            $conditionCounts[$condition] += (int) (
                                $attributes['total'] ?? 0
                            );
                        }
                    }

                    return [
                        'total' => $total,
                        'by_type' => $typeCounts,
                        'by_condition' => $conditionCounts,
                    ];
                }
            );
        } catch (\Throwable $e) {

            Log::error('Gagal mengambil statistik Survey123', [
                'jenis_data' => $jenisData,
                'message' => $e->getMessage(),
            ]);

            $surveyError = 'Data kondisi bangunan gagal dimuat.';
        }

        // ==========================================
        // 7. FORMAT DATA ASET
        // ==========================================

        $asset = [
            'total' => $surveySummary['total'],
            'by_type' => [],
        ];

        foreach ($buildingTypeDefinitions as $key => $label) {

            $asset['by_type'][] = [
                'key' => $key,
                'label' => $label,
                'count' => $surveySummary['by_type'][$key] ?? 0,
            ];
        }

        // ==========================================
        // 8. FORMAT KONDISI BANGUNAN
        // ==========================================

        $conditionCounts = $surveySummary['by_condition'];

        $totalRatedBuildings = array_sum($conditionCounts);

        $totalSurveyBuildings = $surveySummary['total'];

        $buildingConditionSummary = [];

        foreach ($conditionDefinitions as $key => $definition) {

            $count = $conditionCounts[$key] ?? 0;

            $percentage = $totalRatedBuildings > 0
                ? ($count / $totalRatedBuildings) * 100
                : 0;

            $buildingConditionSummary[] = [
                'key' => $key,
                'label' => $definition['label'],
                'count' => $count,
                'percentage' => round($percentage, 1),
                'tone' => $definition['tone'],
            ];
        }

        // ==========================================
        // 9. METRIK DASHBOARD
        // ==========================================


        // ==========================================
        // 9. METRIK DASHBOARD
        // ==========================================

        $totalDI = count(
            $dashboard['irrigation_summary'] ?? []
        );

        $metrics = [
            [
                'Luas Baku',
                number_format(
                    (float) ($dashboard['standard_area'] ?? 0),
                    2,
                    ',',
                    '.'
                ),
                'Hektare (Ha)',
                'padi',
            ],
            [
                'Luas Potensial',
                number_format(
                    (float) ($dashboard['potential_area'] ?? 0),
                    2,
                    ',',
                    '.'
                ),
                'Hektare (Ha)',
                'growth',
            ],
            [
                'Luas Fungsional',
                number_format(
                    (float) ($dashboard['functional_area'] ?? 0),
                    2,
                    ',',
                    '.'
                ),
                'Hektare (Ha)',
                'functional',
            ],
            [
                'Jumlah Daerah Irigasi',
                $totalDI,
                'Daerah Irigasi',
                'calculator',
            ],
        ];

        // ==========================================
        // 10. KIRIM DATA KE VIEW
        // ==========================================

        return view('dashboard.pages.dashboard', compact(
            'dashboard',
            'jenisData',
            'metrics',
            'asset',
            'p3aSummary',
            'buildingConditionSummary',
            'totalSurveyBuildings',
            'totalRatedBuildings',
            'surveyError'
        ));
    }

    public function exportPdf(
        Request $request,
        IrrigationDashboardService $irrigationDashboard,
        Survey123Service $surveyService
    ) {
        // Ambil dan validasi jenis data
        $jenisData = ucfirst(
            strtolower($request->query('jenis_data', 'Baru'))
        );

        if (!in_array($jenisData, ['Baru', 'Awal'], true)) {
            $jenisData = 'Baru';
        }

        // Samakan parameter request dengan dashboard
        $request->query->set('jenis_data', $jenisData);

        // Gunakan kembali data yang dibangun oleh dashboard
        $view = $this->index(
            $request,
            $irrigationDashboard,
            $surveyService
        );

        // Ambil seluruh data dari View dashboard
        $data = $view->getData();

        // Tambahkan informasi waktu cetak
        $data['tanggalCetak'] = now();

        // Generate PDF
        $pdf = Pdf::loadView(
            'dashboard.pages.pdf.laporan-irigasi',
            $data
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'Laporan-Data-' . $jenisData . '-Irigasi.pdf'
        );
    }

    public function map()
    {
        return view('dashboard.pages.map');
    }
    public function login()
    {
        $state = Str::random(40);

        session(['arcgis_oauth_state' => $state]);

        $query = http_build_query([
            'client_id' => config('services.arcgis.client_id'),
            'response_type' => 'code',
            'redirect_uri' => config('services.arcgis.redirect_uri'),
            'state' => $state,
        ]);

        return redirect(
            config('services.arcgis.portal') .
                '/sharing/rest/oauth2/authorize?' . $query
        );
    }


    // callback insert  koneksi
    public function callback(Request $request)
    {
        $code = $request->query('code');

        // Periksa authorization code
        if (!$code) {
            return response()->json([
                'status' => false,
                'message' => 'Authorization code tidak ditemukan.',
                'error' => $request->query('error'),
                'error_description' => $request->query('error_description'),
            ], 400);
        }

        // Tukar authorization code dengan access token
        $response = Http::asForm()->post(
            config('services.arcgis.portal') . '/sharing/rest/oauth2/token',
            [
                'client_id' => config('services.arcgis.client_id'),
                'client_secret' => config('services.arcgis.client_secret'),
                'grant_type' => 'authorization_code',
                'code' => $code,
                'redirect_uri' => config('services.arcgis.redirect_uri'),
                'f' => 'json',
            ]
        );

        $data = $response->json();

        // Periksa respons ArcGIS
        if (!$response->successful() || empty($data['access_token'])) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mendapatkan access token.',
                'response' => $data,
            ], 400);
        }

        // Simpan token menggunakan Eloquent Model
        $connection = ArcGISConnection::updateOrCreate(
            ['id' => 1],
            [
                'username' => $data['username'] ?? null,

                'access_token' => Crypt::encryptString(
                    $data['access_token']
                ),

                'refresh_token' => !empty($data['refresh_token'])
                    ? Crypt::encryptString($data['refresh_token'])
                    : null,

                'expires_at' => now()->addSeconds(
                    $data['expires_in'] ?? 1800
                ),
            ]
        );

        return response()->json([
            'status' => true,
            'message' => 'Koneksi ArcGIS berhasil disimpan.',
            'username' => $connection->username,
            'database_id' => $connection->id,
        ]);
    }

    private function getArcGISAccessToken()
    {
        $token = session('arcgis_access_token');

        $expiresAt = session('arcgis_expires_at');

        // Token masih berlaku
        if (
            $token &&
            $expiresAt &&
            now()->timestamp < ($expiresAt - 60)
        ) {
            return $token;
        }

        $refreshToken = session('arcgis_refresh_token');

        if (!$refreshToken) {
            return null;
        }

        // Refresh Access Token
        $response = Http::asForm()->post(
            config('services.arcgis.portal') .
                '/sharing/rest/oauth2/token',
            [
                'client_id' => config('services.arcgis.client_id'),
                'grant_type' => 'refresh_token',
                'refresh_token' => $refreshToken,
                'f' => 'json',
            ]
        );

        $data = $response->json();

        if (
            !$response->successful() ||
            isset($data['error']) ||
            empty($data['access_token'])
        ) {
            session()->forget([
                'arcgis_access_token',
                'arcgis_refresh_token',
                'arcgis_expires_at',
            ]);

            return null;
        }

        session([
            'arcgis_access_token' => $data['access_token'],

            'arcgis_expires_at' => now()
                ->addSeconds($data['expires_in'] ?? 1800)
                ->timestamp,
        ]);

        return $data['access_token'];
    }
    public function profile()
    {
        $token = $this->getArcGISAccessToken();

        if (!$token) {
            return redirect('/arcgis/login');
        }

        $response = Http::get(
            config('services.arcgis.portal') .
                '/sharing/rest/community/self',
            [
                'f' => 'json',
                'token' => $token,
            ]
        );

        return response()->json($response->json());
    }
    public function layers()
    {
        $token = $this->getArcGISAccessToken();


        if (!$token) {
            return response()->json([
                'message' => 'Autentikasi ArcGIS diperlukan.',
            ], 401);
        }

        $url = config('services.arcgis.feature_layer_url');

        $response = Http::get($url, [
            'f' => 'json',
            'token' => $token,
        ]);

        return response()->json(
            $response->json(),
            $response->status()
        );
    }
    // public function features()
    // {
    //     $token = $this->arcgisAuth->getSharedAccessToken();

    //     if (!$token) {
    //         return response()->json([
    //             'message' => 'Koneksi ArcGIS belum tersedia atau perlu otorisasi ulang administrator.'
    //         ], 401);
    //     }

    //     $response = Http::timeout(30)->get(
    //         config('services.arcgis.feature_layer_url') . '/0/query',
    //         [
    //             'where' => '1=1',
    //             'outFields' => '*',
    //             'returnGeometry' => 'true',
    //             'outSR' => 4326,
    //             'f' => 'json',
    //             'token' => $token,
    //         ]
    //     );

    //     $data = $response->json();

    //     if (!$response->successful() || isset($data['error'])) {
    //         return response()->json([
    //             'message' => 'Gagal mengambil data ArcGIS.',
    //             'detail' => $data['error'] ?? $response->body(),
    //         ], 502);
    //     }

    //     return response()->json($data);
    // }

    public function features()
    {
        $token = $this->arcgisAuth->getSharedAccessToken();

        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Koneksi ArcGIS belum tersedia.'
            ], 401);
        }

        $featureLayerUrl = config('services.arcgis.gis_feature_layer_url');

        if (!$featureLayerUrl || !filter_var($featureLayerUrl, FILTER_VALIDATE_URL)) {
            return response()->json([
                'status' => false,
                'message' => 'GIS Feature Layer URL belum dikonfigurasi.'
            ], 500);
        }

        $response = Http::timeout(30)->get(
            rtrim($featureLayerUrl, '/') . '/0/query',
            [
                'where' => '1=1',
                'outFields' => '*',
                'returnGeometry' => 'true',
                'outSR' => 4326,
                'f' => 'json',
                'token' => $token,
            ]
        );

        $data = $response->json();

        if (!$response->successful() || isset($data['error'])) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil data GIS.',
                'detail' => $data['error'] ?? $response->body(),
            ], 502);
        }

        return response()->json($data);
    }
    public function featuresIrigasi()
    {
        $token = $this->arcgisAuth->getSharedAccessToken();

        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Koneksi ArcGIS belum tersedia.'
            ], 401);
        }

        $layers = $this->getActiveGisLayers();

        if ($layers->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'Tidak ada layer GIS aktif.'
            ], 404);
        }

        $allFeatures = [];
        $errors = [];

        foreach ($layers as $layer) {

            // Ambil URL FeatureServer dari database
            $url = rtrim($layer->feature_service_url, '/');

            // Pastikan URL mengarah ke sublayer
            if (!preg_match('/\/\d+$/', $url)) {
                $url .= '/0';
            }

            try {
                $response = Http::timeout(30)->get(
                    $url . '/query',
                    [
                        'where' => '1=1',
                        'outFields' => '*',
                        'returnGeometry' => 'true',
                        'outSR' => 4326,
                        'f' => 'json',
                        'token' => $token,
                    ]
                );

                $data = $response->json();

                if (
                    !$response->successful() ||
                    isset($data['error'])
                ) {
                    $errors[] = [
                        'layer' => $layer->name,
                        'detail' => $data['error'] ?? $response->body()
                    ];

                    continue;
                }

                foreach ($data['features'] ?? [] as $feature) {

                    $feature['attributes']['gis_layer_id'] = $layer->id;
                    $feature['attributes']['gis_layer_name'] = $layer->name;
                    $feature['attributes']['irrigation_area'] = $layer->irrigation_area;

                    // Warna dinamis dari database
                    $feature['attributes']['gis_layer_color'] =
                        $layer->color ?? [255, 152, 0, 0.5];

                    $allFeatures[] = $feature;
                }
            } catch (\Throwable $e) {

                $errors[] = [
                    'layer' => $layer->name,
                    'detail' => $e->getMessage()
                ];
            }
        }

        if (empty($allFeatures) && !empty($errors)) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil seluruh data GIS.',
                'errors' => $errors
            ], 502);
        }

        return response()->json([
            'status' => true,
            'features' => $allFeatures,
            'total_features' => count($allFeatures),
            'total_layers' => $layers->count(),
            'errors' => $errors
        ]);
    }
    private function getActiveGisLayers()
    {
        return GisLayer::query()
            ->where('status', 'active')
            ->whereNotNull('feature_service_url')
            ->get();
    }
    public function featuresAhaPotensial()
    {
        $token = $this->arcgisAuth->getSharedAccessToken();

        if (!$token) {
            return response()->json([
                'status' => false,
                'message' => 'Koneksi ArcGIS belum tersedia.'
            ], 401);
        }

        $url = config('services.arcgis.potential_aha_layer_url');
        $layerId = config('services.arcgis.irigasi_layer_id', 0);

        $response = Http::timeout(30)->get(
            rtrim($url, '/') . '/' . $layerId . '/query',
            [
                'where' => '1=1',
                'outFields' => '*',
                'returnGeometry' => 'true',
                'outSR' => 4326,
                'f' => 'json',
                'token' => $token,
            ]
        );

        $data = $response->json();

        if (!$response->successful() || isset($data['error'])) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil data Polygon Irigasi.',
                'detail' => $data['error'] ?? $response->body(),
            ], 502);
        }

        return response()->json($data);
    }

    public function indexshp()
    {
        $gis_layer = GisLayer::where('status', 'active')->get();
        // dd($gis_layer);
        return view('dashboard.pages.shp.index', compact('gis_layer'));
    }
    public function updateColor(Request $request, GisLayer $gisLayer)
    {
        $validated = $request->validate([
            'color' => ['required', 'json'],
        ]);

        $color = json_decode($validated['color'], true);

        // Validasi struktur RGBA
        if (
            !is_array($color) ||
            count($color) !== 4 ||
            !is_numeric($color[0]) ||
            !is_numeric($color[1]) ||
            !is_numeric($color[2]) ||
            !is_numeric($color[3]) ||
            $color[0] < 0 || $color[0] > 255 ||
            $color[1] < 0 || $color[1] > 255 ||
            $color[2] < 0 || $color[2] > 255 ||
            $color[3] < 0 || $color[3] > 1
        ) {
            return back()->with('error', 'Format warna tidak valid.');
        }

        $gisLayer->color = [
            (int) $color[0],
            (int) $color[1],
            (int) $color[2],
            (float) $color[3],
        ];

        $gisLayer->save();

        return back()->with('success', 'Warna layer berhasil diperbarui.');
    }
    public function destroy(GisLayer $gisLayer)
    {
        $gisLayer->delete();

        return redirect()
            ->back()
            ->with('success', 'Data layer berhasil dihapus.');
    }
    public function haltambahshp()
    {
        return view('dashboard.pages.shp.tambah');
    }
    public function admin_laporan()
    {
        $laporan =  LaporanKerusakan::get();

        return view('dashboard.pages.laporan.index', compact('laporan'));
    }
    public function detail_laporan($id)
    {
        $laporan =  LaporanKerusakan::findOrFail($id);
        $d_laporan = DetailSaluranLaporanKerusakan::where('laporan_kerusakan_id', $id)->get();
        $foto_laporan = FotoLaporanKerusakan::where('laporan_kerusakan_id', $id)->get();
        // dd([
        //     'laporan' => $laporan,
        //     'detail_laporan' => $d_laporan,
        //     'foto_laporan' => $foto_laporan,
        // ]);

        return view('dashboard.pages.laporan.detail', compact('laporan', 'd_laporan', 'foto_laporan'));
    }
    public function respons_laporan(Request $request, $id)
    {
        $data = $request->validate([
            'tindak_lanjut' => [
                'required',
                'string',
            ],
            'status' => [
                'required',
                Rule::enum(StatusLaporanKerusakan::class)
                    ->only([
                        StatusLaporanKerusakan::Diproses,
                        StatusLaporanKerusakan::Selesai,
                    ]),
            ],
        ], [
            'tindak_lanjut.required' => 'Tindak lanjut wajib diisi.',
            'status.required' => 'Silakan pilih status laporan.',
        ]);

        $laporan = LaporanKerusakan::findOrFail($id);

        $laporan->update([
            'tindak_lanjut' => $data['tindak_lanjut'],
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('DetailLaporan', $laporan->id)
            ->with('success', 'Respons laporan berhasil disimpan.');
    }

    public function admin_maps()
    {
        $maps = Maps::get();

        return view('dashboard.pages.maps.index', compact('maps'));
    }
    public function tambah_maps(Request $request)
    {

        DB::beginTransaction();

        try {


            $maps = Maps::create([
                'date' => $request->date,
                'embed' => $request->embed,
            ]);

            DB::commit();
            return response()->json([
                'status' => 1,
                'message' => 'maps berhasil ditambahkan'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status' => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    public function edit_maps(Request $request, $id)
    {
        $request->validate([
            'di' => ['required', 'string', 'max:255'],
            'embed' => ['required', 'string'],
        ]);

        $maps = Maps::findOrFail($id);

        $maps->update([
            'di' => $request->di,
            'embed' => $request->embed,
        ]);

        return redirect()
            ->route('HalamanAdminmaps')
            ->with('success', 'Data maps berhasil diperbarui.');
    }
    public function maps_destroy(Maps $maps)
    {
        DB::beginTransaction();

        try {

            // hapus file gambar jika ada
            if ($maps->logo && file_exists(public_path($maps->logo))) {
                unlink(public_path($maps->logo));
            }

            // hapus data
            $maps->delete();

            DB::commit();

            return response()->json([
                'status'  => 1,
                'message' => 'Data maps berhasil dihapus'
            ]);
        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => 0,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // ==========================================
    // MANAJEMEN USER
    // ==========================================

    // Menampilkan daftar user
    public function admin_users()
    {
        $users = User::get();

        return view('dashboard.pages.users.index', compact('users'));
    }

    // Halaman tambah user
    public function tambah_user()
    {
        return view('dashboard.pages.users.tambah');
    }

    // Simpan user baru
    public function store_user(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'surveyor'])],
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()
            ->route('HalamanAdminUsers')
            ->with('success', 'User berhasil ditambahkan.');
    }

    // Halaman edit user
    public function edit_user($id)
    {
        $user = User::findOrFail($id);

        return view('dashboard.pages.users.edit', compact('user'));
    }

    // Update user
    public function update_user(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'surveyor'])],
        ]);

        // Password hanya diperbarui jika diisi
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('HalamanAdminUsers')
            ->with('success', 'User berhasil diperbarui.');
    }

    // Hapus user
    // Hapus user
    public function hapus_user(int $id)
    {
        $user = User::findOrFail($id);

        // Mencegah penghapusan akun sendiri
        if ((int) $user->id === (int) Auth::id()) {
            return redirect()
                ->route('HalamanAdminUsers')
                ->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('HalamanAdminUsers')
            ->with('success', 'User berhasil dihapus.');
    }

    public function PAIndex()
    {
        $p3as = P3A::latest()->get();

        return view('dashboard.pages.p3a.index', compact('p3as'));
    }
    public function PATambah()
    {
        return view('dashboard.pages.p3a.tambah');
    }
    public function PAStore(Request $request)
    {

        $validated = $request->validate([
            'nama_p3a' => 'required|string|max:255',
            'tanggal_pembentukan' => 'nullable|date',
            'desa' => 'nullable|string|max:150',
            'kecamatan' => 'nullable|string|max:150',
            'kabupaten' => 'nullable|string|max:150',
            'provinsi' => 'nullable|string|max:150',
            'luas_layanan_irigasi' => 'nullable|numeric|min:0',
            'nama_ketua' => 'nullable|string|max:255',
            'nik' => 'nullable',
            'no_hp' => 'nullable|string|max:20',
            'informasi_tambahan' => 'nullable|string',
        ]);

        P3A::create($validated);

        return redirect()
            ->route('p3a.index')
            ->with('success', 'Data P3A berhasil ditambahkan.');
    }
    public function PAEdit($id)
    {
        $p3a = P3A::findOrFail($id);

        return view('dashboard.pages.p3a.edit', compact('p3a'));
    }
    public function PAUpdate(Request $request, $id)
    {
        $p3a = P3A::findOrFail($id);
        // dd($request->all());
        $validated = $request->validate([
            'nama_p3a' => 'required|string|max:255',
            'tanggal_pembentukan' => 'nullable|date',
            'desa' => 'nullable|string|max:150',
            'kecamatan' => 'nullable|string|max:150',
            'kabupaten' => 'nullable|string|max:150',
            'provinsi' => 'nullable|string|max:150',
            'luas_layanan_irigasi' => 'nullable|numeric|min:0',
            'nama_ketua' => 'nullable|string|max:255',
            'nik' => 'nullable',
            'no_hp' => 'nullable|string|max:20',
            'informasi_tambahan' => 'nullable|string',
        ]);

        $p3a->update($validated);

        return redirect()
            ->route('p3a.index')
            ->with('success', 'Data P3A berhasil diperbarui.');
    }
    public function PADelete($id)
    {
        $p3a = P3A::findOrFail($id);
        $p3a->delete();

        return redirect()
            ->route('p3a.index')
            ->with('success', 'Data P3A berhasil dihapus.');
    }
}
