<?php

namespace App\Services\Gis;

use App\Models\GisUpload;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\Process;

class GisFileProcessor
{
    public function process(GisUpload $upload): array
    {
        $sourcePath = storage_path(
            'app/' . $upload->storage_path
        );

        if (!File::exists($sourcePath)) {
            throw new RuntimeException('File upload tidak ditemukan.');
        }

        $workDir = storage_path(
            'app/gis/processing/' . $upload->id
        );

        File::ensureDirectoryExists($workDir);

        $extension = strtolower(
            pathinfo($sourcePath, PATHINFO_EXTENSION)
        );

        $inputPath = $sourcePath;

        // 1. Ekstrak KMZ menjadi KML
        if ($extension === 'kmz') {
            $inputPath = $this->extractKmz(
                $sourcePath,
                $workDir
            );
        }

        // 2. Validasi format input
        $allowedFormats = ['zip', 'kml', 'geojson', 'json'];

        if (!in_array($extension, $allowedFormats, true)) {
            if ($extension !== 'kmz') {
                throw new RuntimeException(
                    'Format file tidak didukung.'
                );
            }
        }

        // 3. Output GeoJSON
        $outputPath = $workDir . '/output.geojson';

        // 4. Konversi menggunakan GDAL
        $this->convertToGeoJson(
            $inputPath,
            $outputPath
        );

        if (!File::exists($outputPath)) {
            throw new RuntimeException(
                'File GeoJSON hasil konversi tidak ditemukan.'
            );
        }

        if (File::size($outputPath) <= 0) {
            throw new RuntimeException(
                'File GeoJSON hasil konversi kosong.'
            );
        }

        return [
            'file_path' => $outputPath,
            'format' => 'geojson',
            'arcgis_item_type' => 'GeoJson',
            'work_dir' => $workDir,
        ];
    }

    private function extractKmz(
        string $sourcePath,
        string $workDir
    ): string {

        $zip = new \ZipArchive();

        if ($zip->open($sourcePath) !== true) {
            throw new RuntimeException(
                'File KMZ tidak dapat dibuka.'
            );
        }

        $kmlEntry = null;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            if (
                strtolower(pathinfo($name, PATHINFO_EXTENSION))
                === 'kml'
            ) {
                $kmlEntry = $name;
                break;
            }
        }

        if (!$kmlEntry) {
            $zip->close();

            throw new RuntimeException(
                'File KML tidak ditemukan di dalam KMZ.'
            );
        }

        // Baca isi KML langsung dari arsip untuk menghindari
        // ekstraksi path arbitrer dari ZIP.
        $content = $zip->getFromName($kmlEntry);

        $zip->close();

        if ($content === false || trim($content) === '') {
            throw new RuntimeException(
                'Isi KML kosong atau tidak dapat dibaca.'
            );
        }

        $kmlPath = $workDir . '/source.kml';

        File::put($kmlPath, $content);

        return $kmlPath;
    }

    private function convertToGeoJson(
        string $inputPath,
        string $outputPath
    ): void {

        $process = new Process([
            config('services.gis.ogr2ogr', 'ogr2ogr'),
            '-f',
            'GeoJSON',
            $outputPath,
            $inputPath,
            '-t_srs',
            'EPSG:4326',
        ]);

        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException(
                'Konversi GIS gagal: ' .
                    $process->getErrorOutput()
            );
        }
    }
}
