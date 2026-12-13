<?php

namespace App\Http\Controllers;

use App\Models\ArcGISConnection;
use App\Models\GisLayer;
use App\Models\LaporanKerusakan;
use App\Models\DetailSaluranLaporanKerusakan;
use App\Models\FotoLaporanKerusakan;
use App\Services\ArcGIS\ArcGISAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Enum\StatusLaporanKerusakan;
use Illuminate\Validation\Rule;
use App\Services\Gis\IrrigationDashboardService;

class DashboardController extends Controller
{
    public function __construct(private readonly ArcGISAuthService $arcgisAuth) {}
    public function index(IrrigationDashboardService $irrigationDashboard)
    {
        $dashboard = $irrigationDashboard->getDashboardData();

        return view('dashboard.pages.dashboard', compact('dashboard'));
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
}
