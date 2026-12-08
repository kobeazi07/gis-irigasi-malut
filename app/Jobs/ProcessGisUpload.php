<?php

namespace App\Jobs;

use App\Models\GisUpload;
use App\Models\GisUploadLog;
use App\Models\GisLayerTable;
use App\Services\Gis\ArcGISService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Throwable;

class ProcessGisUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 600;

    public function __construct(
        public int $uploadId
    ) {}

    public function handle(ArcGISService $arcgis): void
    {
        $upload = GisUpload::with('layer')->findOrFail($this->uploadId);

        try {
            $upload->update([
                'status' => 'processing',
                'error_message' => null,
            ]);

            $this->log(
                'file_validation',
                'processing',
                'Memvalidasi file GeoJSON.'
            );

            $filePath = Storage::disk('local')->path(
                $upload->storage_path
            );

            if (!file_exists($filePath)) {
                throw new \Exception('File GeoJSON tidak ditemukan di server.');
            }

            $geojson = json_decode(
                file_get_contents($filePath),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (
                ($geojson['type'] ?? null) !== 'FeatureCollection' ||
                empty($geojson['features'])
            ) {
                throw new \Exception('Struktur GeoJSON tidak valid.');
            }

            $featureCount = count($geojson['features']);

            $this->log(
                'file_validation',
                'success',
                "GeoJSON valid. Total fitur: {$featureCount}"
            );
            // 1. Upload GeoJSON ke ArcGIS Online
            if (empty($upload->source_item_id)) {

                $this->log(
                    'arcgis_add_item',
                    'processing',
                    'Mengirim GeoJSON ke ArcGIS Online.'
                );

                $item = $arcgis->uploadItem($filePath, [
                    'title' => $upload->layer->name,
                    'type' => 'GeoJson',
                ]);

                $sourceItemId = $item['id'];

                $upload->update([
                    'source_item_id' => $sourceItemId,
                ]);

                $this->log(
                    'arcgis_add_item',
                    'success',
                    'GeoJSON berhasil ditambahkan ke ArcGIS Online.',
                    ['source_item_id' => $sourceItemId]
                );
            } else {
                // Gunakan item yang sudah pernah diupload
                $sourceItemId = $upload->source_item_id;
            }

            // 2. Publish menjadi Hosted Feature Layer
            $this->log(
                'arcgis_publish',
                'processing',
                'Memublikasikan GeoJSON menjadi Hosted Feature Layer.'
            );

            // $published = $arcgis->publishItem($sourceItemId);

            // $serviceItemId = $published['serviceItemId'];
            // $serviceUrl = $published['serviceUrl'];
            $published = $arcgis->publishItem($sourceItemId);

            $serviceItemId = $published['serviceItemId'] ?? null;
            $serviceUrl = $published['serviceUrl'] ?? null;

            if (!$serviceItemId || !$serviceUrl) {
                throw new \Exception(
                    'Publish berhasil dipanggil, tetapi Service Item ID atau URL tidak tersedia.'
                );
            }

            $upload->update([
                'service_item_id' => $serviceItemId,
            ]);

            $this->log(
                'arcgis_publish',
                'success',
                'Hosted Feature Layer berhasil dipublikasikan.',
                [
                    'service_item_id' => $serviceItemId,
                    'service_url' => $serviceUrl,
                ]
            );
            // 3. Verifikasi Feature Service
            $this->log(
                'feature_service_check',
                'processing',
                'Memeriksa metadata Feature Service.'
            );

            // $service = $arcgis->getFeatureService($serviceUrl);

            // if (empty($service['layers'])) {
            //     throw new \Exception(
            //         'Feature Service berhasil dibuat, tetapi tidak memiliki layer.'
            //     );
            // }
            $service = $this->waitForFeatureService(
                $arcgis,
                $serviceUrl
            );

            if (empty($service['layers'])) {
                throw new \Exception(
                    'Feature Service berhasil dibuat, tetapi tidak memiliki layer.'
                );
            }
            $this->log(
                'feature_service_check',
                'success',
                'Feature Service berhasil diverifikasi.',
                ['layers' => $service['layers']]
            );

            // 4. Simpan hasil ke database
            DB::transaction(function () use (
                $upload,
                $sourceItemId,
                $serviceItemId,
                $serviceUrl,
                $service,
                $featureCount
            ) {
                $layer = $upload->layer()
                    ->lockForUpdate()
                    ->firstOrFail();

                $layer->update([
                    'arcgis_item_id' => $serviceItemId,
                    'feature_service_url' => $serviceUrl,
                    'total_features' => $featureCount,
                    'status' => 'active',
                    'active_upload_id' => $upload->id,
                ]);

                // Simpan informasi sublayer
                foreach ($service['layers'] as $item) {
                    GisLayerTable::updateOrCreate(
                        [
                            'gis_layer_id' => $layer->id,
                            'arcgis_layer_id' => $item['id'],
                        ],
                        [
                            'layer_name' => $item['name'] ?? 'Layer',
                            'geometry_type' => $item['geometryType'] ?? null,
                        ]
                    );
                }

                $upload->update([
                    'service_item_id' => $serviceItemId,
                    'status' => 'published',
                    'total_features' => $featureCount,
                    'published_at' => now(),
                ]);
            });


            $this->log(
                'final_verification',
                'success',
                'Upload dan publikasi GeoJSON selesai.'
            );
        } catch (Throwable $e) {
            $upload->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            $this->log(
                'process_failed',
                'failed',
                $e->getMessage()
            );

            throw $e;
        }
    }

    private function log(
        string $step,
        string $status,
        string $message,
        array $details = []
    ): void {
        GisUploadLog::create([
            'gis_upload_id' => $this->uploadId,
            'step' => $step,
            'status' => $status,
            'message' => $message,
            'details' => $details ?: null,
            'started_at' => now(),
            'finished_at' => now(),
        ]);
    }

    // waiting gis upload
    private function waitForFeatureService(
        ArcGISService $arcgis,
        string $serviceUrl
    ): array {
        $maxAttempts = 30;
        $lastError = null;

        for ($i = 1; $i <= $maxAttempts; $i++) {
            try {
                $service = $arcgis->getFeatureService($serviceUrl);

                if (!empty($service['layers'])) {
                    $this->log(
                        'feature_service_check',
                        'success',
                        "Feature Service siap pada percobaan ke-{$i}.",
                        [
                            'attempt' => $i,
                            'layers' => $service['layers'],
                        ]
                    );

                    return $service;
                }

                $lastError = 'Feature Service belum memiliki layer.';
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
            }

            $this->log(
                'feature_service_check',
                'processing',
                "Menunggu Feature Service siap. Percobaan {$i}/{$maxAttempts}.",
                [
                    'attempt' => $i,
                    'last_error' => $lastError,
                ]
            );

            if ($i < $maxAttempts) {
                sleep(10);
            }
        }

        throw new \RuntimeException(
            'Feature Service belum siap setelah 5 menit. ' .
                ($lastError ?? '')
        );
    }
}
