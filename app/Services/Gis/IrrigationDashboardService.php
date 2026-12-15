<?php

namespace App\Services\Gis;

use App\Models\GisLayer;
use App\Services\ArcGIS\ArcGISAuthService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class IrrigationDashboardService
{
    private const DASHBOARD_CACHE_TTL = 300; // 5 menit
    private const METADATA_CACHE_TTL = 3600; // 1 jam

    public function __construct(
        private readonly ArcGISAuthService $arcgisAuth
    ) {}

    /**
     * Mengambil data dashboard dengan cache.
     */
    // public function getDashboardData(): array
    // {
    //     return Cache::remember(
    //         'irrigation_dashboard_data_v2',
    //         now()->addSeconds(self::DASHBOARD_CACHE_TTL),
    //         fn() => $this->buildDashboardData()
    //     );
    // }
    public function getDashboardData(?string $jenisData = null): array
    {
        $cacheKey = 'irrigation_dashboard_data_v3_' .
            strtolower($jenisData ?? 'all');

        return Cache::remember(
            $cacheKey,
            now()->addSeconds(self::DASHBOARD_CACHE_TTL),
            fn() => $this->buildDashboardData($jenisData)
        );
    }
    /**
     * Proses pengambilan dan pengolahan data dashboard.
     */
    private function buildDashboardData(?string $jenisData = null): array
    {
        $layers = GisLayer::query()
            ->where('status', 'active')
            ->whereNotNull('feature_service_url')
            ->when(
                $jenisData,
                fn($query) => $query->where('jenis_data', $jenisData)
            )
            ->get();

        $result = [
            'total_layers' => $layers->count(),
            'total_features' => 0,
            'potential_area' => 0,
            'functional_area' => 0,
            'canal_length' => 0,
            'details' => [],
            'irrigation_summary' => [],
            'errors' => [],
        ];

        if ($layers->isEmpty()) {
            return $result;
        }

        $token = $this->arcgisAuth->getSharedAccessToken();

        if (!$token) {
            throw new RuntimeException('Token ArcGIS tidak tersedia.');
        }

        foreach ($layers as $layer) {
            try {
                $baseUrl = rtrim(
                    $layer->feature_service_url,
                    '/'
                );

                // Metadata disimpan dalam cache selama 1 jam.
                $metadata = Cache::remember(
                    'arcgis_layer_metadata_' . $layer->id . '_' . md5($baseUrl),
                    now()->addSeconds(self::METADATA_CACHE_TTL),
                    fn() => $this->getLayerMetadata($baseUrl, $token)
                );

                $fields = collect($metadata['fields'] ?? [])
                    ->pluck('name')
                    ->map(fn($field) => strtolower($field))
                    ->all();

                $category = strtolower(
                    (string) $layer->category
                );

                $objectIdField = $metadata['objectIdField']
                    ?? $metadata['objectIdFieldName']
                    ?? null;

                // Susun statistik sesuai kategori layer.
                $statistics = [];

                if ($objectIdField) {
                    $statistics[] = [
                        'statisticType' => 'count',
                        'onStatisticField' => $objectIdField,
                        'outStatisticFieldName' => 'total_features',
                    ];
                }

                if (
                    in_array($category, ['potensial', 'fungsional']) &&
                    in_array('luas_ha', $fields)
                ) {
                    $statistics[] = [
                        'statisticType' => 'sum',
                        'onStatisticField' => $this->getOriginalFieldName(
                            $metadata,
                            'luas_ha'
                        ),
                        'outStatisticFieldName' => 'total_area',
                    ];
                }

                if (
                    $category === 'saluran' &&
                    in_array('panjang_m', $fields)
                ) {
                    $statistics[] = [
                        'statisticType' => 'sum',
                        'onStatisticField' => $this->getOriginalFieldName(
                            $metadata,
                            'panjang_m'
                        ),
                        'outStatisticFieldName' => 'total_length',
                    ];
                }

                // Satu request untuk seluruh statistik layer.
                $stats = $this->getLayerStatistics(
                    $baseUrl,
                    $statistics,
                    $token
                );

                $featureCount = (int) (
                    $stats['total_features'] ?? 0
                );

                $area = (float) (
                    $stats['total_area'] ?? 0
                );

                $length = (float) (
                    $stats['total_length'] ?? 0
                );

                $result['total_features'] += $featureCount;

                $detail = [
                    'id' => $layer->id,
                    'name' => $layer->name,
                    'category' => $category,
                    'irrigation_area' => $layer->irrigation_area,
                    'feature_count' => $featureCount,
                    'area_ha' => $area,
                    'length_m' => $length,
                ];

                if ($category === 'potensial') {
                    $result['potential_area'] += $area;
                }

                if ($category === 'fungsional') {
                    $result['functional_area'] += $area;
                }

                if ($category === 'saluran') {
                    $result['canal_length'] += $length;
                }

                $result['details'][] = $detail;
            } catch (\Throwable $e) {
                $result['errors'][] = [
                    'layer' => $layer->name,
                    'message' => $e->getMessage(),
                ];
            }
        }

        $result['irrigation_summary'] = $this->buildIrrigationSummary(
            $result['details']
        );

        return $result;
    }

    /**
     * Mengambil metadata layer.
     */
    private function getLayerMetadata(
        string $baseUrl,
        string $token
    ): array {
        $response = Http::connectTimeout(5)
            ->timeout(15)
            ->get($baseUrl . '/0', [
                'f' => 'json',
                'token' => $token,
            ]);

        $data = $response->json();

        if (
            !$response->successful() ||
            !is_array($data) ||
            isset($data['error'])
        ) {
            throw new RuntimeException(
                'Gagal membaca metadata Feature Service.'
            );
        }

        return $data;
    }

    /**
     * Mengambil seluruh statistik dalam satu request.
     */
    private function getLayerStatistics(
        string $baseUrl,
        array $statistics,
        string $token
    ): array {
        if (empty($statistics)) {
            return [];
        }

        $response = Http::connectTimeout(5)
            ->timeout(15)
            ->get($baseUrl . '/0/query', [
                'where' => '1=1',
                'outStatistics' => json_encode($statistics),
                'returnGeometry' => 'false',
                'f' => 'json',
                'token' => $token,
            ]);

        $data = $response->json();

        if (
            !$response->successful() ||
            !is_array($data) ||
            isset($data['error'])
        ) {
            throw new RuntimeException(
                'Gagal mengambil statistik Feature Service.'
            );
        }

        return $data['features'][0]['attributes'] ?? [];
    }

    /**
     * Mendapatkan nama field asli dari metadata.
     */
    private function getOriginalFieldName(
        array $metadata,
        string $fieldName
    ): string {
        foreach ($metadata['fields'] ?? [] as $field) {
            if (
                strtolower($field['name'] ?? '') === $fieldName
            ) {
                return $field['name'];
            }
        }

        return $fieldName;
    }

    /**
     * Rekapitulasi berdasarkan Daerah Irigasi.
     */
    private function buildIrrigationSummary(
        array $details
    ): array {
        $summary = [];

        foreach ($details as $detail) {
            $area = trim(
                (string) ($detail['irrigation_area'] ?? '')
            );

            if ($area === '') {
                continue;
            }

            $areaKey = strtolower(
                preg_replace(
                    '/\s+/',
                    ' ',
                    preg_replace('/[-_]+/', ' ', $area)
                )
            );

            if (!isset($summary[$areaKey])) {
                $summary[$areaKey] = [
                    'name' => ucwords($areaKey),
                    'functional_area' => 0,
                    'potential_area' => 0,
                    'feature_count' => 0,
                    'canal_length' => 0,
                ];
            }

            $summary[$areaKey]['feature_count'] +=
                $detail['feature_count'];

            if ($detail['category'] === 'fungsional') {
                $summary[$areaKey]['functional_area'] +=
                    $detail['area_ha'];
            }

            if ($detail['category'] === 'potensial') {
                $summary[$areaKey]['potential_area'] +=
                    $detail['area_ha'];
            }

            if ($detail['category'] === 'saluran') {
                $summary[$areaKey]['canal_length'] +=
                    $detail['length_m'];
            }
        }

        ksort($summary);

        return array_values($summary);
    }
}
