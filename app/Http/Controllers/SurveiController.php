<?php

namespace App\Http\Controllers;

use App\Http\Requests\SimpanSurveiRequest;
use App\Models\Survei;
use App\Services\ArcGIS\ArcGISAuthService;
use App\Services\ArcGIS\Survey123Service;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class SurveiController extends Controller
{
    public function __construct(private readonly ArcGISAuthService $arcgisAuth) {}

    public function index(): View
    {
        $surveiLokal = Survei::query()
            ->latest('id')
            ->get(['id', 'jenis_bangunan', 'tipe_bangunan', 'fungsi_bangunan', 'kondisi_bangunan', 'tanggal_survei', 'lintang', 'bujur'])
            ->map(static fn (Survei $survei): array => [
                'id' => 'Survei '.$survei->id,
                'jenis' => $survei->jenis_bangunan->label(),
                'tipe' => $survei->tipe_bangunan,
                'fungsi' => $survei->fungsi_bangunan->label(),
                'kondisi' => $survei->kondisi_bangunan->label(),
                'tanggal' => $survei->tanggal_survei,
                'koordinat' => $survei->lintang.', '.$survei->bujur,
            ])->all();

        $riwayatArcgisGagal = false;
        $surveiArcgis = [];
        try {
            $hasil = app(Survey123Service::class)->getSurveys();
            $surveiArcgis = array_map(static function (array $fitur): array {
                $atribut = $fitur['attributes'] ?? [];
                $geometri = $fitur['geometry'] ?? [];
                $objectId = $atribut['objectid'] ?? $atribut['OBJECTID'] ?? null;
                $waktu = $atribut['tanggal_survei'] ?? null;

                return [
                    'id' => $objectId === null ? '–' : 'ArcGIS '.$objectId,
                    'jenis' => $atribut['jenis_bangunan'] ?? '–',
                    'tipe' => $atribut['tipe_bangunan'] ?? '–',
                    'fungsi' => $atribut['fungsi_bangunan'] ?? '–',
                    'kondisi' => $atribut['kondisi_bangunan'] ?? '–',
                    'tanggal' => is_numeric($waktu) ? Carbon::createFromTimestampMs($waktu) : null,
                    'koordinat' => isset($geometri['x'], $geometri['y']) ? $geometri['y'].', '.$geometri['x'] : '–',
                ];
            }, $hasil['features'] ?? []);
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

    public function create(): View
    {
        return view('dashboard.pages.survey.tambah');
    }

    public function store(SimpanSurveiRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['tanda_tangan']);
        $disk = Storage::disk('local');
        $jalur = null;

        try {
            $jalur = $disk->putFileAs(
                'tanda-tangan-survei',
                $request->file('tanda_tangan'),
                Str::uuid().'.png',
            );

            if ($jalur === false) {
                throw new RuntimeException('Berkas tanda tangan survei gagal disimpan.');
            }

            $survei = Survei::query()->create([
                ...$data,
                'lintang' => round((float) $data['lintang'], 6),
                'bujur' => round((float) $data['bujur'], 6),
                'jalur_berkas_tanda_tangan' => $jalur,
            ]);
        } catch (Throwable $error) {
            if (is_string($jalur)) {
                $disk->delete($jalur);
            }

            report($error);

            return to_route('survey.create')
                ->withInput()
                ->with('error', 'Survei belum dapat disimpan. Gambar ulang tanda tangan, lalu coba lagi.');
        }

        return redirect(route('survey.index'));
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

        $url = rtrim($featureLayerUrl, '/').'/0/query';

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

        $url = $baseUrl.'/0/'.$objectId.'/attachments';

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

        $url = $baseUrl.'/0/'.$objectId
            .'/attachments/'.$attachmentId;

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
        $url = rtrim($featureLayerUrl, '/').'/0';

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
}
