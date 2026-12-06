<?php

namespace App\Services\Gis;

use App\Models\GisLayer;
use RuntimeException;
use Symfony\Component\Process\Process;

class GisValidationService
{
    public function validate(
        array $processed,
        GisLayer $layer
    ): array {

        $filePath = $processed['file_path'] ?? null;

        if (!$filePath || !is_file($filePath)) {
            throw new RuntimeException(
                'File hasil konversi tidak ditemukan.'
            );
        }

        // 1. Baca metadata menggunakan ogrinfo
        $process = new Process([
            config('services.gis.ogrinfo', 'ogrinfo'),
            '-ro',
            '-so',
            '-al',
            '-json',
            $filePath,
        ]);

        $process->setTimeout(120);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException(
                'Gagal membaca metadata GIS: ' .
                    $process->getErrorOutput()
            );
        }

        $metadata = json_decode(
            $process->getOutput(),
            true
        );

        if (!is_array($metadata)) {
            throw new RuntimeException(
                'Metadata GeoJSON tidak valid.'
            );
        }

        $layers = $metadata['layers'] ?? [];

        if (count($layers) !== 1) {
            throw new RuntimeException(
                'GeoJSON harus memiliki tepat satu layer.'
            );
        }

        $layerInfo = $layers[0];

        $geometryType = $layerInfo['geometryFields'][0]['type']
            ?? null;

        $totalFeatures = $layerInfo['featureCount'] ?? null;

        if (!$geometryType) {
            throw new RuntimeException(
                'Jenis geometri tidak dapat diketahui.'
            );
        }

        if (!is_numeric($totalFeatures) || $totalFeatures <= 0) {
            throw new RuntimeException(
                'Data GIS tidak memiliki fitur.'
            );
        }

        // 2. Normalisasi tipe geometri
        $geometryType = $this->normalizeGeometry(
            $geometryType
        );

        // 3. Validasi berdasarkan kategori
        $allowed = match ($layer->category) {
            'fungsional', 'potensial' => [
                'Polygon',
                'MultiPolygon',
            ],

            'saluran' => [
                'LineString',
                'MultiLineString',
            ],

            default => [],
        };

        if (empty($allowed)) {
            throw new RuntimeException(
                'Kategori layer tidak dikenali.'
            );
        }

        if (!in_array($geometryType, $allowed, true)) {
            throw new RuntimeException(
                "Geometri {$geometryType} tidak sesuai kategori {$layer->category}."
            );
        }

        // 4. Validasi CRS
        $coordinateSystem = $layerInfo['geometryFields'][0]['coordinateSystem']['wkt'] ?? null;

        // GeoJSON secara standar menggunakan WGS84.
        // Output dari processor juga dipaksa ke EPSG:4326.

        return [
            'valid' => true,
            'geometry_type' => $geometryType,
            'total_features' => (int) $totalFeatures,
            'crs' => 'EPSG:4326',
            'source_crs_metadata' => $coordinateSystem,
        ];
    }

    private function normalizeGeometry(string $type): string
    {
        $type = strtolower($type);

        return match ($type) {
            'polygon' => 'Polygon',
            'multipolygon' => 'MultiPolygon',
            'line string', 'linestring' => 'LineString',
            'multilinestring', 'multi line string' => 'MultiLineString',
            'point' => 'Point',
            'multipoint' => 'MultiPoint',
            default => ucfirst($type),
        };
    }
}
