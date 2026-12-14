<?php

namespace App\Services\Gis;

use App\Models\GisLayer;
use App\Services\ArcGIS\ArcGISAuthService;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class IrrigationDashboardService
{
    public function __construct(
        private readonly ArcGISAuthService $arcgisAuth
    ) {}

    /**
     * Mengambil dan mengolah data dashboard dari seluruh layer aktif.
     */
    public function getDashboardData(): array
    {
        // Ambil access token ArcGIS
        $token = $this->arcgisAuth->getSharedAccessToken();

        if (!$token) {
            throw new RuntimeException(
                'Token ArcGIS tidak tersedia.'
            );
        }

        // Hanya mengambil layer dengan status active
        $layers = GisLayer::query()
            ->where('status', 'active')
            ->whereNotNull('feature_service_url')
            ->get();

        // Struktur awal data dashboard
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

        // Proses setiap layer aktif
        foreach ($layers as $layer) {
            try {
                $baseUrl = rtrim(
                    $layer->feature_service_url,
                    '/'
                );

                // Ambil metadata Feature Layer
                $metadataResponse = Http::timeout(30)
                    ->get($baseUrl . '/0', [
                        'f' => 'json',
                        'token' => $token,
                    ]);

                $metadata = $metadataResponse->json();

                if (
                    !$metadataResponse->successful() ||
                    isset($metadata['error'])
                ) {
                    throw new RuntimeException(
                        'Gagal membaca metadata Feature Service.'
                    );
                }

                // Identifikasi field yang tersedia
                $fields = collect($metadata['fields'] ?? [])
                    ->pluck('name')
                    ->map(fn($field) => strtolower($field))
                    ->all();

                // Ambil jumlah fitur
                $countResponse = Http::timeout(30)
                    ->get($baseUrl . '/0/query', [
                        'where' => '1=1',
                        'returnCountOnly' => 'true',
                        'f' => 'json',
                        'token' => $token,
                    ]);

                $countData = $countResponse->json();

                if (
                    !$countResponse->successful() ||
                    isset($countData['error'])
                ) {
                    throw new RuntimeException(
                        'Gagal mengambil jumlah fitur.'
                    );
                }

                $featureCount = (int) (
                    $countData['count'] ?? 0
                );

                $result['total_features'] += $featureCount;

                // Informasi dasar setiap layer
                $category = strtolower(
                    (string) $layer->category
                );

                $detail = [
                    'id' => $layer->id,
                    'name' => $layer->name,
                    'category' => $category,
                    'irrigation_area' => $layer->irrigation_area,
                    'feature_count' => $featureCount,
                    'area_ha' => 0,
                    'length_m' => 0,
                ];

                // Hitung luas potensial dan fungsional
                if (
                    in_array(
                        $category,
                        ['potensial', 'fungsional']
                    ) &&
                    in_array('luas_ha', $fields)
                ) {
                    $detail['area_ha'] = $this->sumField(
                        $baseUrl,
                        'LUAS_HA',
                        $token
                    );

                    if ($category === 'potensial') {
                        $result['potential_area'] +=
                            $detail['area_ha'];
                    }

                    if ($category === 'fungsional') {
                        $result['functional_area'] +=
                            $detail['area_ha'];
                    }
                }

                // Hitung panjang saluran
                if (
                    $category === 'saluran' &&
                    in_array('panjang_m', $fields)
                ) {
                    $detail['length_m'] = $this->sumField(
                        $baseUrl,
                        'Panjang_m',
                        $token
                    );

                    $result['canal_length'] +=
                        $detail['length_m'];
                }

                // Simpan detail layer
                $result['details'][] = $detail;
            } catch (\Throwable $e) {
                $result['errors'][] = [
                    'layer' => $layer->name,
                    'message' => $e->getMessage(),
                ];
            }
        }

        // ==========================================
        // REKAP DATA BERDASARKAN DAERAH IRIGASI
        // ==========================================

        foreach ($result['details'] as $detail) {
            $area = trim(
                (string) $detail['irrigation_area']
            );

            if ($area === '') {
                continue;
            }

            // Normalisasi nama DI:
            // Aha dan AHA menjadi satu wilayah.
            // gane-timur menjadi Gane Timur.
            $areaKey = strtolower(
                preg_replace(
                    '/\s+/',
                    ' ',
                    preg_replace('/[-_]+/', ' ', $area)
                )
            );

            // Buat data awal DI jika belum tersedia
            if (
                !isset(
                    $result['irrigation_summary'][$areaKey]
                )
            ) {
                $result['irrigation_summary'][$areaKey] = [
                    'name' => ucwords($areaKey),
                    'functional_area' => 0,
                    'potential_area' => 0,
                    'feature_count' => 0,
                    'canal_length' => 0,
                ];
            }

            // Referensi data rekap DI
            $summary = &$result['irrigation_summary'][$areaKey];

            // Total jumlah fitur
            $summary['feature_count'] +=
                $detail['feature_count'];

            // Total luas fungsional
            if ($detail['category'] === 'fungsional') {
                $summary['functional_area'] +=
                    $detail['area_ha'];
            }

            // Total luas potensial
            if ($detail['category'] === 'potensial') {
                $summary['potential_area'] +=
                    $detail['area_ha'];
            }

            // Total panjang saluran
            if ($detail['category'] === 'saluran') {
                $summary['canal_length'] +=
                    $detail['length_m'];
            }

            unset($summary);
        }

        // Urutkan DI berdasarkan nama
        ksort($result['irrigation_summary']);

        // Ubah associative array menjadi indexed array
        $result['irrigation_summary'] = array_values(
            $result['irrigation_summary']
        );

        return $result;
    }

    /**
     * Menghitung total nilai suatu field menggunakan ArcGIS Statistics.
     */
    private function sumField(
        string $baseUrl,
        string $field,
        string $token
    ): float {
        $response = Http::timeout(30)
            ->get($baseUrl . '/0/query', [
                'where' => '1=1',
                'outStatistics' => json_encode([
                    [
                        'statisticType' => 'sum',
                        'onStatisticField' => $field,
                        'outStatisticFieldName' => 'total_value',
                    ],
                ]),
                'f' => 'json',
                'token' => $token,
            ]);

        $data = $response->json();

        if (
            !$response->successful() ||
            isset($data['error'])
        ) {
            throw new RuntimeException(
                'Gagal menghitung total ' . $field . '.'
            );
        }

        return (float) (
            $data['features'][0]['attributes']['total_value'] ?? 0
        );
    }
}
