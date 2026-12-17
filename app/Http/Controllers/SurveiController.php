<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanSurveiRequest;
use App\Models\Survei;
use App\Services\ArcGIS\ArcGISAuthService;
use App\Services\ArcGIS\Survey123Service;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SurveiController extends Controller
{
    public function __construct(
        private readonly ArcGISAuthService $arcgisAuth,
        private readonly Survey123Service $service
    ) {}

    // public function index(): View
    // {
    //     $surveiLokal = Survei::query()
    //         ->latest('id')
    //         ->get(['id', 'jenis_bangunan', 'tipe_bangunan', 'fungsi_bangunan', 'kondisi_bangunan', 'tanggal_survei', 'lintang', 'bujur'])
    //         ->map(static fn(Survei $survei): array => [
    //             'id' => 'Survei ' . $survei->id,
    //             'jenis' => $survei->jenis_bangunan->label(),
    //             'tipe' => $survei->tipe_bangunan,
    //             'fungsi' => $survei->fungsi_bangunan->label(),
    //             'kondisi' => $survei->kondisi_bangunan->label(),
    //             'tanggal' => $survei->tanggal_survei,
    //             'koordinat' => $survei->lintang . ', ' . $survei->bujur,
    //         ])->all();
    //     // dd($surveiLokal);
    //     $riwayatArcgisGagal = false;
    //     $surveiArcgis = [];
    //     try {
    //         $hasil = app(Survey123Service::class)->getSurveys();
    //         $surveiArcgis = array_map(static function (array $fitur): array {
    //             $atribut = $fitur['attributes'] ?? [];
    //             $geometri = $fitur['geometry'] ?? [];
    //             $objectId = $atribut['objectid'] ?? $atribut['OBJECTID'] ?? null;
    //             $waktu = $atribut['tanggal_survei'] ?? null;

    //             return [
    //                 'id' => $objectId === null ? '–' : 'ArcGIS ' . $objectId,
    //                 'jenis' => $atribut['jenis_bangunan'] ?? '–',
    //                 'tipe' => $atribut['tipe_bangunan'] ?? '–',
    //                 'fungsi' => $atribut['fungsi_bangunan'] ?? '–',
    //                 'kondisi' => $atribut['kondisi_bangunan'] ?? '–',
    //                 'tanggal' => is_numeric($waktu) ? Carbon::createFromTimestampMs($waktu) : null,
    //                 'koordinat' => isset($geometri['x'], $geometri['y']) ? $geometri['y'] . ', ' . $geometri['x'] : '–',
    //             ];
    //         }, $hasil['features'] ?? []);
    //     } catch (Throwable $error) {
    //         $riwayatArcgisGagal = true;
    //         Log::error('Gagal mengambil data Survey123', [
    //             'message' => $error->getMessage(),
    //         ]);
    //     }

    //     return view('dashboard.pages.survey.index', [
    //         'survei' => [...$surveiLokal, ...$surveiArcgis],
    //         'riwayatArcgisGagal' => $riwayatArcgisGagal,
    //     ]);
    // }


    public function index(): View
    {
        // Data survei lokal dari database
        $surveiLokal = Survei::query()
            ->latest('id')
            ->get([
                'id',
                'jenis_bangunan',
                'tipe_bangunan',
                'fungsi_bangunan',
                'kondisi_bangunan',
                'tanggal_survei',
                'lintang',
                'bujur',
            ])
            ->map(static fn(Survei $survei): array => [
                'id' => $survei->id,
                'id_label' => 'Survei ' . $survei->id,
                'sumber' => 'lokal',
                'jenis' => $survei->jenis_bangunan->label(),
                'tipe' => $survei->tipe_bangunan,
                'fungsi' => $survei->fungsi_bangunan->label(),
                'kondisi' => $survei->kondisi_bangunan->label(),
                'tanggal' => $survei->tanggal_survei,
                'koordinat' => $survei->lintang . ', ' . $survei->bujur,
            ])
            ->all();

        // Data survei ArcGIS
        $riwayatArcgisGagal = false;
        $surveiArcgis = [];

        try {
            $hasil = app(Survey123Service::class)->getSurveys();

            // $surveiArcgis = array_map(
            //     static function (array $fitur): array {
            //         $atribut = $fitur['attributes'] ?? [];
            //         $geometri = $fitur['geometry'] ?? [];

            //         $objectId = $atribut['objectid']
            //             ?? $atribut['OBJECTID']
            //             ?? null;

            //         $waktu = $atribut['tanggal_survei'] ?? null;

            //         return [
            //             'id' => $objectId,
            //             'id_label' => $objectId === null
            //                 ? '–'
            //                 : 'ArcGIS ' . $objectId,
            //             'sumber' => 'arcgis',
            //             'jenis' => $atribut['jenis_bangunan'] ?? '–',
            //             'tipe' => $atribut['tipe_bangunan'] ?? '–',
            //             'fungsi' => $atribut['fungsi_bangunan'] ?? '–',
            //             'kondisi' => $atribut['kondisi_bangunan'] ?? '–',
            //             'tanggal' => is_numeric($waktu)
            //                 ? Carbon::createFromTimestampMs((int) $waktu)
            //                 : null,
            //             'koordinat' => isset($geometri['x'], $geometri['y'])
            //                 ? $geometri['y'] . ', ' . $geometri['x']
            //                 : '–',
            //         ];
            //     },
            //     $hasil['features'] ?? []
            // );
        } catch (Throwable $error) {
            $riwayatArcgisGagal = true;

            Log::error('Gagal mengambil data Survey123', [
                'message' => $error->getMessage(),
            ]);
        }

        return view('dashboard.pages.survey.index', [
            'survei' => [...$surveiLokal, ...$surveiArcgis],
            'riwayatArcgisGagal' => $riwayatArcgisGagal,
        ]);
    }


    public function detail($id)
    {
        $detail = Survei::findorfail($id);

        return view('dashboard.pages.survey.detail', compact('detail'));
    }

    public function foto(Survei $survei, string $kategori): StreamedResponse
    {
        $jalur = $survei->getAttribute('jalur_berkas_' . $kategori);

        $disk = Storage::disk('local');

        abort_unless(
            $jalur && $disk->exists($jalur),
            404,
            'File foto tidak ditemukan.'
        );

        $stream = $disk->readStream($jalur);

        abort_unless(
            is_resource($stream),
            404,
            'File tidak dapat dibaca.'
        );

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->buffer(stream_get_contents($stream))
            ?: 'application/octet-stream';

        rewind($stream);

        return response()->stream(
            function () use ($stream): void {
                try {
                    fpassthru($stream);
                } finally {
                    if (is_resource($stream)) {
                        fclose($stream);
                    }
                }
            },
            200,
            [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }
    public function create(): View
    {
        return view('dashboard.pages.survey.tambah');
    }

    public function store(SimpanSurveiRequest $request): RedirectResponse|JsonResponse
    {
        $fieldFoto = array_keys(Survei::KATEGORI_FOTO);
        $data = Arr::except($request->validated(), $fieldFoto);
        $disk = Storage::disk('local');
        $jalurFoto = [];

        $clientUuid = $data['client_uuid'];

        // Cek apakah survei dengan UUID yang sama sudah tersimpan.
        $surveiLama = Survei::query()
            ->where('client_uuid', $clientUuid)
            ->first();

        if ($surveiLama) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Survei sudah pernah disinkronkan.',
                    'data' => [
                        'id' => $surveiLama->id,
                        'client_uuid' => $surveiLama->client_uuid,
                        'status' => $surveiLama->status,
                    ],
                    'duplicate' => true,
                ]);
            }

            return to_route('survey.index')
                ->with('success', 'Survei sudah tersimpan sebelumnya.')
                ->with('survei_draft_tersimpan', $clientUuid);
        }

        try {
            foreach ($fieldFoto as $field) {
                $foto = $request->file($field);
                if ($foto === null) {
                    continue;
                }

                $jalur = $disk->putFile('foto-survei', $foto);
                if ($jalur === false) {
                    throw new RuntimeException('Berkas foto survei gagal disimpan.');
                }

                $jalurFoto['jalur_berkas_' . $field] = $jalur;
            }

            $survei = Survei::query()->create([
                ...$data,
                ...$jalurFoto,
                'lintang' => round((float) $data['lintang'], 6),
                'bujur' => round((float) $data['bujur'], 6),
                'status' => 'draft',
            ]);
        } catch (Throwable $error) {
            $disk->delete(array_values($jalurFoto));

            // Menangani kemungkinan UUID yang sama masuk bersamaan.
            $surveiLama = Survei::query()
                ->where('client_uuid', $clientUuid)
                ->first();

            if ($surveiLama) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => true,
                        'message' => 'Survei sudah pernah disinkronkan.',
                        'data' => [
                            'id' => $surveiLama->id,
                            'client_uuid' => $surveiLama->client_uuid,
                            'status' => $surveiLama->status,
                        ],
                        'duplicate' => true,
                    ]);
                }

                return to_route('survey.index')
                    ->with('success', 'Survei sudah tersimpan sebelumnya.')
                    ->with('survei_draft_tersimpan', $clientUuid);
            }

            report($error);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Survei belum berhasil disimpan.',
                ], 500);
            }

            return to_route('survey.create')
                ->withInput()
                ->with('error', 'Survei belum dapat disimpan. Pilih kembali foto, lalu coba lagi.');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'status' => true,
                'message' => 'Survei berhasil disinkronkan.',
                'data' => [
                    'id' => $survei->id,
                    'client_uuid' => $survei->client_uuid,
                    'status' => $survei->status,
                ],
                'duplicate' => false,
            ], 201);
        }

        return to_route('survey.index')
            ->with('success', 'Survei berhasil disimpan.')
            ->with('survei_draft_tersimpan', $clientUuid);
    }

    public function surveyPoints(): JsonResponse
    {
        $token = $this->arcgisAuth->getSharedAccessToken();

        if (! $token) {
            return response()->json([
                'status' => false,
                'message' => 'Token ArcGIS tidak tersedia.',
            ], 401);
        }

        // URL khusus Survey123
        $featureLayerUrl = config('services.arcgis.survey123_feature_layer_url');

        if (! $featureLayerUrl) {
            return response()->json([
                'status' => false,
                'message' => 'Survey123 Feature Layer URL belum dikonfigurasi.',
            ], 500);
        }

        $url = rtrim($featureLayerUrl, '/') . '/0/query';

        $response = Http::timeout(30)->get($url, [
            'where' => '1=1',
            'outFields' => '*',
            'returnGeometry' => 'true',
            'outSR' => 4326,
            'f' => 'json',
            'token' => $token,
        ]);

        $data = $response->json();

        if (! $response->successful() || isset($data['error'])) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil data Survey123.',
                'detail' => $data['error'] ?? $response->body(),
            ], 502);
        }

        return response()->json($data);
    }

    public function surveyAttachments(string $objectId): JsonResponse
    {
        $token = $this->arcgisAuth->getSharedAccessToken();

        if (! $token) {
            return response()->json([
                'status' => false,
                'message' => 'Token ArcGIS tidak tersedia.',
            ], 401);
        }

        $baseUrl = rtrim(
            config('services.arcgis.survey123_feature_layer_url', ''),
            '/'
        );

        if (! $baseUrl) {
            return response()->json([
                'status' => false,
                'message' => 'URL Survey123 belum dikonfigurasi.',
            ], 500);
        }

        $url = $baseUrl . '/0/' . $objectId . '/attachments';

        $response = Http::timeout(20)->get($url, [
            'f' => 'json',
            'token' => $token,
        ]);

        if (! $response->successful()) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mengambil attachment ArcGIS.',
                'detail' => $response->body(),
            ], $response->status());
        }

        $data = $response->json();

        if (isset($data['error'])) {
            return response()->json([
                'status' => false,
                'message' => 'ArcGIS mengembalikan error.',
                'detail' => $data['error'],
            ], 502);
        }

        $attachments = collect($data['attachmentInfos'] ?? [])
            ->map(function ($attachment) use ($objectId) {
                return [
                    'id' => $attachment['id'],
                    'name' => $attachment['name'] ?? 'Foto Survey',
                    'contentType' => $attachment['contentType'] ?? null,
                    'size' => $attachment['size'] ?? null,
                    'url' => url(
                        "/arcgis/features/survey-points/{$objectId}/attachments/{$attachment['id']}/image"
                    ),
                ];
            })
            ->values();

        return response()->json([
            'status' => true,
            'objectid' => $objectId,
            'total' => $attachments->count(),
            'attachments' => $attachments,
        ]);
    }

    public function surveyAttachmentImage(string $objectId, string $attachmentId): Response
    {
        $token = $this->arcgisAuth->getSharedAccessToken();

        if (! $token) {
            return response('Token ArcGIS tidak tersedia.', 401);
        }

        $baseUrl = rtrim(
            config('services.arcgis.survey123_feature_layer_url', ''),
            '/'
        );

        if (! $baseUrl) {
            return response('URL Survey123 belum dikonfigurasi.', 500);
        }

        $url = $baseUrl . '/0/' . $objectId
            . '/attachments/' . $attachmentId;

        $response = Http::timeout(30)->get($url, [
            'token' => $token,
        ]);

        if (! $response->successful()) {
            return response('Foto tidak dapat diambil.', $response->status());
        }

        $contentType = $response->header('Content-Type')
            ?? 'application/octet-stream';

        return response($response->body(), 200)
            ->header('Content-Type', $contentType)
            ->header('Cache-Control', 'private, max-age=300');
    }

    public function testSurvey123Token(): JsonResponse
    {
        $token = $this->arcgisAuth->getSharedAccessToken();

        if (! $token) {
            return response()->json([
                'status' => false,
                'message' => 'Token tidak berhasil diperoleh.',
            ], 401);
        }

        $connection = $this->arcgisAuth->getSharedConnection();

        $featureLayerUrl = config(
            'services.arcgis.survey123_feature_layer_url'
        );

        if (! $featureLayerUrl) {
            return response()->json([
                'status' => false,
                'message' => 'Survey123 Feature Layer URL belum dikonfigurasi.',
            ], 500);
        }

        // TEST 1: Validasi token ke ArcGIS Portal
        $portalResponse = Http::timeout(20)->get(
            'https://www.arcgis.com/sharing/rest/community/self',
            [
                'f' => 'json',
                'token' => $token,
            ]
        );

        $portalData = $portalResponse->json();

        // TEST 2: Validasi token ke Survey123 Feature Layer
        $url = rtrim($featureLayerUrl, '/') . '/0';

        $layerResponse = Http::timeout(20)->get($url, [
            'f' => 'json',
            'token' => $token,
        ]);

        $layerData = $layerResponse->json();

        return response()->json([
            'connection_id' => $connection?->id,
            'expires_at' => $connection?->expires_at,

            'portal_test' => [
                'http_status' => $portalResponse->status(),
                'success' => ! isset($portalData['error']),
                'error' => $portalData['error'] ?? null,
                'username' => $portalData['username'] ?? null,
            ],

            'survey123_test' => [
                'http_status' => $layerResponse->status(),
                'success' => ! isset($layerData['error']),
                'error' => $layerData['error'] ?? null,
                'layer_name' => $layerData['name'] ?? null,
            ],
        ]);
    }

    /**
     * Mengambil nilai asli dari Enum.
     */
    private function enumValue($value): ?string
    {
        if ($value instanceof \BackedEnum) {
            return (string) $value->value;
        }

        return $value !== null ? (string) $value : null;
    }

    /**
     * Memperbarui data survei pada database lokal.
     */
    private function updateLocalSurvey(
        Request $request,
        Survei $survei
    ): void {

        // Validasi input
        $validated = $request->validate([
            'jenis_bangunan' => ['required', 'string'],
            'tipe_bangunan' => ['nullable', 'string', 'max:255'],
            'fungsi_bangunan' => ['required', 'string'],
            'kondisi_bangunan' => ['required', 'string'],
            'tanggal_survei' => ['required', 'date'],
            'lintang' => ['nullable', 'numeric', 'between:-90,90'],
            'bujur' => ['nullable', 'numeric', 'between:-180,180'],
            'tanda_tangan' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ]);

        // Update informasi survei
        $survei->jenis_bangunan = $validated['jenis_bangunan'];
        $survei->tipe_bangunan = $validated['tipe_bangunan'] ?? null;
        $survei->fungsi_bangunan = $validated['fungsi_bangunan'];
        $survei->kondisi_bangunan = $validated['kondisi_bangunan'];
        $survei->tanggal_survei = $validated['tanggal_survei'];

        $survei->lintang = isset($validated['lintang'])
            ? round((float) $validated['lintang'], 6)
            : null;

        $survei->bujur = isset($validated['bujur'])
            ? round((float) $validated['bujur'], 6)
            : null;

        // Upload tanda tangan jika ada file baru
        if ($request->hasFile('tanda_tangan')) {

            $disk = Storage::disk('local');

            $jalurLama = $survei->jalur_berkas_tanda_tangan;

            $file = $request->file('tanda_tangan');

            $jalurBaru = $disk->putFileAs(
                'tanda-tangan-survei',
                $file,
                Str::uuid() . '.' . $file->extension()
            );

            if ($jalurBaru === false) {
                throw new RuntimeException(
                    'Gagal menyimpan tanda tangan survei.'
                );
            }

            $survei->jalur_berkas_tanda_tangan = $jalurBaru;

            // Hapus file lama jika upload baru berhasil
            if ($jalurLama) {
                $disk->delete($jalurLama);
            }
        }

        // Simpan perubahan
        $survei->save();
    }


    public function save(
        Request $request,
        $id
    ): RedirectResponse {

        $survei = Survei::findOrFail($id);

        try {

            $this->updateLocalSurvey($request, $survei);

            return redirect()
                ->route('survey.detail', $survei->id)
                ->with('success', 'Data survei berhasil disimpan.');
        } catch (Throwable $e) {

            Log::error('Gagal menyimpan survei lokal', [
                'survei_id' => $survei->id,
                'message' => $e->getMessage(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data survei.');
        }
    }

    /**
     * SIMPAN DAN PUBLIKASI KE ARCGIS
     */

    // public function publish(Request $request, $id): RedirectResponse
    // {
    //     // dd('STEP 1: METHOD PUBLISH TERPANGGIL');
    //     $survei = Survei::findOrFail($id);

    //     // dd([
    //     //     'step' => 'STEP 2: DATA SURVEI DITEMUKAN',
    //     //     'id' => $survei->id,
    //     //     'jenis_bangunan' => $survei->jenis_bangunan,
    //     //     'lintang' => $survei->lintang,
    //     //     'bujur' => $survei->bujur,
    //     //     'arcgis_object_id' => $survei->arcgis_object_id,
    //     // ]);
    //     try {
    //         // 1. Simpan perubahan ke database lokal
    //         $this->updateLocalSurvey($request, $survei);

    //         // 2. Validasi koordinat
    //         if ($survei->lintang === null || $survei->bujur === null) {
    //             return redirect()
    //                 ->route('survey.detail', $survei->id)
    //                 ->with('error', 'Data tersimpan, tetapi koordinat wajib diisi untuk publikasi.');
    //         }

    //         // 3. Siapkan atribut ArcGIS
    //         $attributes = [
    //             'jenis_bangunan' => $this->enumValue($survei->jenis_bangunan),
    //             'tipe_bangunan' => $survei->tipe_bangunan,
    //             'fungsi_bangunan' => $this->enumValue($survei->fungsi_bangunan),
    //             'kondisi_bangunan' => $this->enumValue($survei->kondisi_bangunan),
    //             'tanggal_survei' => Carbon::parse($survei->tanggal_survei)
    //                 ->startOfDay()
    //                 ->timestamp * 1000,
    //         ];

    //         // 4. Siapkan geometry
    //         $geometry = [
    //             'x' => (float) $survei->bujur,
    //             'y' => (float) $survei->lintang,
    //             'spatialReference' => [
    //                 'wkid' => 4326,
    //             ],
    //         ];
    //         // dd([
    //         //     'step' => 'STEP 3: DATA SIAP DIKIRIM KE ARCGIS',
    //         //     'survei_id' => $survei->id,
    //         //     'attributes' => $attributes,
    //         //     'geometry' => $geometry,
    //         //     'feature_layer_url' => config('services.arcgis.feature_layer_url'),
    //         //     'layer_id' => config('services.arcgis.layer_id'),
    //         // ]);
    //         // 5. Cek publikasi sebelumnya
    //         if ($survei->arcgis_object_id !== null) {

    //             // Update data yang sudah ada di ArcGIS
    //             $result = $this->service->updateSurvey(
    //                 $survei->arcgis_object_id,
    //                 $attributes,
    //                 $geometry
    //             );
    //             // dd([
    //             //     'step' => 'STEP 3: DATA SIAP DIKIRIM KE ARCGIS',
    //             //     'attributes' => $attributes,
    //             //     'geometry' => $geometry,
    //             // ]);

    //             $message = 'Data survei berhasil diperbarui di ArcGIS.';
    //         } else {

    //             // Publikasi pertama ke ArcGIS
    //             $result = $this->service->createSurvey(
    //                 $attributes,
    //                 $geometry
    //             );

    //             // Pastikan Object ID diterima
    //             if (
    //                 empty($result['objectId']) ||
    //                 !is_numeric($result['objectId'])
    //             ) {
    //                 throw new RuntimeException(
    //                     'ArcGIS tidak mengembalikan Object ID yang valid.'
    //                 );
    //             }

    //             // Simpan Object ID ke database lokal
    //             $survei->arcgis_object_id = $result['objectId'];
    //             $survei->save();

    //             $message = 'Data survei berhasil dipublikasikan ke ArcGIS.';
    //         }

    //         // 6. Simpan status publikasi
    //         // Pastikan kolom status tersedia di tabel survei.
    //         $survei->status = 'published';
    //         $survei->save();

    //         // 7. Redirect berhasil
    //         return redirect()
    //             ->route('survey.detail', $survei->id)
    //             ->with('success', $message);
    //     } catch (Throwable $e) {

    //         Log::error('ArcGIS Survey Publish Error', [
    //             'survei_id' => $survei->id,
    //             'arcgis_object_id' => $survei->arcgis_object_id,
    //             'message' => $e->getMessage(),
    //         ]);

    //         return redirect()
    //             ->route('survey.detail', $survei->id)
    //             ->with(
    //                 'error',
    //                 'Data lokal berhasil disimpan, tetapi publikasi ke ArcGIS gagal: '
    //                     . $e->getMessage()
    //             );
    //     }
    // }




    public function publish(Request $request, $id): RedirectResponse
    {
        $survei = Survei::findOrFail($id);

        // Menyimpan daftar perubahan foto agar bisa digunakan
        // dalam proses sinkronisasi attachment ArcGIS.
        $photoChanges = [
            'changed_fields' => [],
            'old_paths' => [],
        ];

        try {
            // =====================================================
            // 1. UPDATE DATA LOKAL
            // =====================================================

            $this->updateLocalSurvey($request, $survei);

            // =====================================================
            // 2. PROSES FOTO BARU DARI FRONTEND
            // =====================================================

            $photoChanges = $this->updateSurveyPhotos(
                $request,
                $survei
            );

            $survei->refresh();

            // =====================================================
            // 3. VALIDASI KOORDINAT
            // =====================================================

            if (
                $survei->lintang === null ||
                $survei->bujur === null
            ) {
                return redirect()
                    ->route('survey.detail', $survei->id)
                    ->with(
                        'error',
                        'Data tersimpan, tetapi koordinat wajib diisi untuk publikasi.'
                    );
            }

            // =====================================================
            // 4. SIAPKAN ATRIBUT ARCGIS
            // =====================================================

            $attributes = [
                'jenis_bangunan' => $this->enumValue(
                    $survei->jenis_bangunan
                ),

                'tipe_bangunan' => $survei->tipe_bangunan,

                'fungsi_bangunan' => $this->enumValue(
                    $survei->fungsi_bangunan
                ),

                'kondisi_bangunan' => $this->enumValue(
                    $survei->kondisi_bangunan
                ),

                'tanggal_survei' => Carbon::parse(
                    $survei->tanggal_survei
                )->startOfDay()->timestamp * 1000,
            ];

            // =====================================================
            // 5. SIAPKAN GEOMETRY
            // =====================================================

            $geometry = [
                'x' => (float) $survei->bujur,
                'y' => (float) $survei->lintang,

                'spatialReference' => [
                    'wkid' => 4326,
                ],
            ];

            // =====================================================
            // 6. CREATE ATAU UPDATE FEATURE ARCGIS
            // =====================================================

            if ($survei->arcgis_object_id !== null) {

                $this->service->updateSurvey(
                    (int) $survei->arcgis_object_id,
                    $attributes,
                    $geometry
                );

                $message = 'Data survei berhasil diperbarui di ArcGIS.';
            } else {

                $result = $this->service->createSurvey(
                    $attributes,
                    $geometry
                );

                if (
                    empty($result['objectId']) ||
                    !is_numeric($result['objectId'])
                ) {
                    throw new RuntimeException(
                        'ArcGIS tidak mengembalikan Object ID yang valid.'
                    );
                }

                $survei->arcgis_object_id = (int) $result['objectId'];

                $survei->save();

                $message = 'Data survei berhasil dipublikasikan ke ArcGIS.';
            }

            // =====================================================
            // 7. VALIDASI OBJECT ID
            // =====================================================

            $objectId = (int) $survei->arcgis_object_id;

            if ($objectId <= 0) {
                throw new RuntimeException(
                    'OBJECTID ArcGIS tidak ditemukan.'
                );
            }

            // =====================================================
            // 8. MAPPING ATTACHMENT
            // =====================================================

            $attachments = [
                'jalur_berkas_foto' => [
                    'keyword' => 'Foto Kondisi Bangunan',

                    'aliases' => [
                        'Foto Survei',
                        'Foto Kondisi Bangunan',
                    ],
                ],

                'jalur_berkas_dokumentasi_bangunan_utama' => [
                    'keyword' => 'Dokumentasi Bangunan Utama',

                    'aliases' => [
                        'Dokumentasi Bangunan Utama',
                    ],
                ],

                'jalur_berkas_dokumentasi_bangunan_irigasi' => [
                    'keyword' => 'Dokumentasi Bangunan Irigasi',

                    'aliases' => [
                        'Dokumentasi Bangunan Irigasi',
                    ],
                ],

                'jalur_berkas_dokumentasi_bangunan_irigasi_sisi_lain' => [
                    'keyword' => 'Dokumentasi Sisi Lain',

                    'aliases' => [
                        'Dokumentasi Sisi Lain',
                        'Dokumentasi Bangunan Irigasi (Foto dari sisi berbeda)',
                    ],
                ],
            ];

            // =====================================================
            // 9. TENTUKAN FOTO YANG PERLU DIUPLOAD
            // =====================================================

            // Jika feature baru dibuat, upload semua foto.
            // Jika feature sudah ada, hanya upload foto yang diganti.

            $isNewFeature = $message ===
                'Data survei berhasil dipublikasikan ke ArcGIS.';

            $fieldsToUpload = $isNewFeature
                ? array_keys($attachments)
                : $photoChanges['changed_fields'];

            $uploadedAttachments = [];
            $deletedAttachments = [];

            // =====================================================
            // 10. AMBIL ATTACHMENT LAMA DARI ARCGIS
            // =====================================================

            $existingAttachments = [];

            if (!empty($fieldsToUpload)) {

                $existingAttachments = $this->service->getAttachments(
                    $objectId
                );
            }

            // =====================================================
            // 11. SINKRONISASI ATTACHMENT
            // =====================================================

            foreach ($attachments as $field => $config) {

                // Foto tidak berubah, tidak perlu upload ulang
                if (!in_array($field, $fieldsToUpload, true)) {
                    continue;
                }

                $filePath = $survei->{$field};

                // Lewati jika tidak ada file
                if (empty($filePath)) {
                    continue;
                }

                // Pastikan file tersedia
                if (!Storage::disk('local')->exists($filePath)) {
                    throw new RuntimeException(
                        "File {$field} tidak ditemukan: {$filePath}"
                    );
                }

                // Cari attachment lama berdasarkan kategori
                $oldAttachmentIds = [];

                foreach ($existingAttachments as $attachment) {

                    $oldKeywords = $attachment['keywords'] ?? '';

                    if (
                        in_array(
                            $oldKeywords,
                            $config['aliases'],
                            true
                        )
                    ) {
                        $oldAttachmentIds[] = (int) $attachment['id'];
                    }
                }

                // =================================================
                // 12. UPLOAD FOTO BARU TERLEBIH DAHULU
                // =================================================

                $uploadResult = $this->service->uploadAttachmentFromPath(
                    $objectId,
                    $filePath,
                    $config['keyword']
                );

                if (!($uploadResult['success'] ?? false)) {
                    throw new RuntimeException(
                        "Upload attachment {$field} gagal."
                    );
                }

                $newAttachmentId = (int) $uploadResult['objectId'];

                $uploadedAttachments[] = [
                    'field' => $field,
                    'attachment_id' => $newAttachmentId,
                    'keywords' => $config['keyword'],
                ];

                Log::info('ArcGIS attachment uploaded', [
                    'survei_id' => $survei->id,
                    'arcgis_object_id' => $objectId,
                    'field' => $field,
                    'attachment_id' => $newAttachmentId,
                    'keywords' => $config['keyword'],
                ]);

                // =================================================
                // 13. HAPUS ATTACHMENT LAMA
                // =================================================

                foreach ($oldAttachmentIds as $oldAttachmentId) {

                    $this->service->deleteAttachment(
                        $objectId,
                        $oldAttachmentId
                    );

                    $deletedAttachments[] = $oldAttachmentId;

                    Log::info('ArcGIS old attachment deleted', [
                        'survei_id' => $survei->id,
                        'arcgis_object_id' => $objectId,
                        'attachment_id' => $oldAttachmentId,
                        'replaced_by' => $newAttachmentId,
                    ]);
                }
            }

            // =====================================================
            // 14. SIMPAN STATUS PUBLIKASI
            // =====================================================

            $survei->status = 'published';

            $survei->save();

            // =====================================================
            // 15. HAPUS FOTO LAMA DARI STORAGE LOKAL
            // =====================================================

            foreach ($photoChanges['old_paths'] as $oldPath) {

                Storage::disk('local')->delete($oldPath);
            }

            // =====================================================
            // 16. CATAT HASIL PUBLIKASI
            // =====================================================

            Log::info('Survey published successfully', [
                'survei_id' => $survei->id,
                'arcgis_object_id' => $objectId,
                'uploaded_attachments' => count($uploadedAttachments),
                'deleted_attachments' => count($deletedAttachments),
            ]);

            // =====================================================
            // 17. REDIRECT BERHASIL
            // =====================================================

            return redirect()
                ->route('survey.detail', $survei->id)
                ->with('success', $message)
                ->with(
                    'attachment_message',
                    count($uploadedAttachments)
                        . ' attachment berhasil disinkronkan ke ArcGIS.'
                );
        } catch (Throwable $e) {

            // =====================================================
            // 18. CATAT ERROR
            // =====================================================

            Log::error('ArcGIS Survey Publish Error', [
                'survei_id' => $survei->id,
                'arcgis_object_id' => $survei->arcgis_object_id,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return redirect()
                ->route('survey.detail', $survei->id)
                ->with(
                    'error',
                    'Publikasi ke ArcGIS gagal: ' . $e->getMessage()
                );
        }
    }



    private function updateSurveyPhotos(
        Request $request,
        Survei $survei
    ): array {
        $mappings = [
            'foto' => 'jalur_berkas_foto',

            'dokumentasi_bangunan_utama'
            => 'jalur_berkas_dokumentasi_bangunan_utama',

            'dokumentasi_bangunan_irigasi'
            => 'jalur_berkas_dokumentasi_bangunan_irigasi',

            'dokumentasi_bangunan_irigasi_sisi_lain'
            => 'jalur_berkas_dokumentasi_bangunan_irigasi_sisi_lain',
        ];

        $newPaths = [];
        $oldPaths = [];
        $changedFields = [];

        foreach ($mappings as $input => $column) {

            // Tidak ada upload baru, pertahankan foto lama
            if (!$request->hasFile($input)) {
                continue;
            }

            $file = $request->file($input);

            if (!$file->isValid()) {
                throw new RuntimeException(
                    "File {$input} tidak valid."
                );
            }

            // Validasi format dan ukuran
            $allowedMimeTypes = [
                'image/jpeg',
                'image/png',
                'image/webp',
            ];

            if (!in_array($file->getMimeType(), $allowedMimeTypes, true)) {
                throw new RuntimeException(
                    "Format file {$input} tidak diperbolehkan."
                );
            }

            if ($file->getSize() > 10 * 1024 * 1024) {
                throw new RuntimeException(
                    "Ukuran file {$input} melebihi 10 MB."
                );
            }

            // Simpan foto baru
            $newPath = $file->store('foto-survei', 'local');

            if (!$newPath) {
                throw new RuntimeException(
                    "Gagal menyimpan foto {$input}."
                );
            }

            $newPaths[$column] = $newPath;
            $changedFields[] = $column;

            // Catat path lama, jangan langsung dihapus
            if ($survei->{$column}) {
                $oldPaths[] = $survei->{$column};
            }
        }

        // Update database jika ada foto baru
        if (!empty($newPaths)) {

            foreach ($newPaths as $column => $path) {
                $survei->{$column} = $path;
            }

            $survei->save();
        }

        return [
            'changed_fields' => $changedFields,
            'old_paths' => $oldPaths,
        ];
    }

    // delete
    public function delete($id): RedirectResponse
    {
        try {
            $survei = Survei::findOrFail($id);

            // Cek apakah data sudah dipublikasikan ke ArcGIS
            $objectId = $survei->arcgis_object_id;

            if ($objectId !== null && trim((string) $objectId) !== '') {

                // Hapus data dari ArcGIS terlebih dahulu
                $this->service->deleteSurvey($objectId);
            }

            // Hapus data lokal jika penghapusan ArcGIS berhasil
            $survei->delete();

            return redirect()
                ->back()
                ->with('success', 'Data survei berhasil dihapus.');
        } catch (\Throwable $e) {

            Log::error('Gagal menghapus data survei', [
                'survei_id' => $id,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->back()
                ->with('error', 'Data survei gagal dihapus: ' . $e->getMessage());
        }
    }
}
