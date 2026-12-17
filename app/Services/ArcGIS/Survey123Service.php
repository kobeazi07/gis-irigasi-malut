<?php

namespace App\Services\ArcGIS;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Survei;
use Illuminate\Support\Facades\Storage;


use RuntimeException;

class Survey123Service
{
    protected string $featureLayerUrl;
    protected string $layerId;

    public function __construct(
        private ArcGISAuthService $auth
    ) {
        $this->featureLayerUrl = rtrim(
            config('services.arcgis.feature_layer_url'),
            '/'
        );

        $this->layerId = (string) config(
            'services.arcgis.layer_id',
            0
        );
    }

    /**
     * URL Feature Layer
     */
    private function layerUrl(): string
    {
        return $this->featureLayerUrl . '/' . $this->layerId;
    }

    /**
     * Parameter request ArcGIS dengan access token
     */
    private function parameters(array $params = []): array
    {
        $params['token'] = $this->auth->getAccessToken();

        return $params;
    }

    /**
     * GET DATA SURVEY
     */
    public function getSurveys(array $filters = []): array
    {
        $params = array_merge([
            'f' => 'json',
            'where' => '1=1',
            'outFields' => '*',
            'returnGeometry' => 'true',
            'resultRecordCount' => 100,
            'orderByFields' => 'OBJECTID DESC',
        ], $filters);

        $response = Http::timeout(30)->get(
            $this->layerUrl() . '/query',
            $this->parameters($params)
        );
        // dd([
        //     'step' => 'STEP 4: RESPONSE DARI ARCGIS',

        //     'url' => $this->layerUrl() . '/addFeatures',

        //     'http_status' => $response->status(),

        //     'response' => $response->json(),

        //     'response_raw' => $response->body(),
        // ]);
        if (!$response->successful()) {
            throw new RuntimeException(
                'Gagal mengambil data ArcGIS.'
            );
        }

        $data = $response->json();

        if (isset($data['error'])) {
            throw new RuntimeException(
                $data['error']['message'] ?? 'ArcGIS query error.'
            );
        }

        return $data;
    }

    /**
     * POST DATA SURVEY
     */
    public function createSurvey(
        array $attributes,
        array $geometry
    ): array {
        $feature = [
            'attributes' => $attributes,
            'geometry' => $geometry,
        ];

        $params = $this->parameters([
            'f' => 'json',
            'features' => json_encode(
                [$feature],
                JSON_UNESCAPED_UNICODE
            ),
        ]);

        $response = Http::asForm()->timeout(30)->post(
            $this->layerUrl() . '/addFeatures',
            $params
        );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Gagal mengirim data ke ArcGIS.'
            );
        }

        $data = $response->json();

        if (isset($data['error'])) {
            throw new RuntimeException(
                $data['error']['message'] ?? 'ArcGIS addFeatures error.'
            );
        }

        $result = $data['addResults'][0] ?? null;

        if (!$result || !($result['success'] ?? false)) {
            throw new RuntimeException(
                $result['error']['description']
                    ?? 'Data gagal disimpan.'
            );
        }

        return $result;
    }


    /**
     * UPDATE DATA SURVEY
     */
    public function updateSurvey(
        int|string $objectId,
        array $attributes,
        array $geometry
    ): array {
        // Pastikan OBJECTID ikut dikirim
        $attributes['OBJECTID'] = (int) $objectId;

        $feature = [
            'attributes' => $attributes,
            'geometry' => $geometry,
        ];

        $params = $this->parameters([
            'f' => 'json',
            'features' => json_encode(
                [$feature],
                JSON_UNESCAPED_UNICODE
            ),
        ]);

        $response = Http::asForm()->timeout(30)->post(
            $this->layerUrl() . '/updateFeatures',
            $params
        );

        if (!$response->successful()) {
            throw new RuntimeException(
                'Gagal memperbarui data di ArcGIS.'
            );
        }

        $data = $response->json();

        if (isset($data['error'])) {
            throw new RuntimeException(
                $data['error']['message'] ?? 'ArcGIS updateFeatures error.'
            );
        }

        $result = $data['updateResults'][0] ?? null;

        if (!$result || !($result['success'] ?? false)) {
            throw new RuntimeException(
                $result['error']['description']
                    ?? 'Data gagal diperbarui di ArcGIS.'
            );
        }

        return $result;
    }
    public function deleteSurvey($objectId): array
    {
        $params = $this->parameters([
            'f' => 'json',
            'objectIds' => (string) $objectId,
        ]);

        $response = Http::asForm()
            ->timeout(30)
            ->post(
                $this->layerUrl() . '/deleteFeatures',
                $params
            );

        if (!$response->successful()) {
            throw new \RuntimeException(
                'Gagal menghubungi ArcGIS. HTTP Status: ' . $response->status()
            );
        }

        $data = $response->json();

        if (isset($data['error'])) {
            throw new \RuntimeException(
                $data['error']['message'] ?? 'Terjadi kesalahan saat menghapus data ArcGIS.'
            );
        }

        $deleteResult = $data['deleteResults'][0] ?? null;

        if (!$deleteResult || !($deleteResult['success'] ?? false)) {
            throw new \RuntimeException(
                $deleteResult['error']['description']
                    ?? 'Data gagal dihapus dari ArcGIS.'
            );
        }

        return $deleteResult;
    }


    // private function updateSurveyPhotos(Request $request, Survei $survei): void
    // {
    //     $mappings = [
    //         'foto' => 'jalur_berkas_foto',

    //         'dokumentasi_bangunan_utama'
    //         => 'jalur_berkas_dokumentasi_bangunan_utama',

    //         'dokumentasi_bangunan_irigasi'
    //         => 'jalur_berkas_dokumentasi_bangunan_irigasi',

    //         'dokumentasi_bangunan_irigasi_sisi_lain'
    //         => 'jalur_berkas_dokumentasi_bangunan_irigasi_sisi_lain',
    //     ];

    //     $newPaths = [];
    //     $oldPaths = [];

    //     foreach ($mappings as $input => $column) {

    //         // Pertahankan foto lama jika tidak ada upload baru
    //         if (!$request->hasFile($input)) {
    //             continue;
    //         }

    //         $file = $request->file($input);

    //         if (!$file->isValid()) {
    //             throw new RuntimeException(
    //                 "File {$input} tidak valid."
    //             );
    //         }

    //         // Simpan foto baru
    //         $newPath = $file->store('foto-survei', 'local');

    //         if (!$newPath) {
    //             throw new RuntimeException(
    //                 "Gagal menyimpan foto {$input}."
    //             );
    //         }

    //         $newPaths[$column] = $newPath;

    //         // Simpan path foto lama untuk dibersihkan
    //         if ($survei->{$column}) {
    //             $oldPaths[] = $survei->{$column};
    //         }
    //     }

    //     // Update database jika terdapat foto baru
    //     if (!empty($newPaths)) {

    //         foreach ($newPaths as $column => $path) {
    //             $survei->{$column} = $path;
    //         }

    //         $survei->save();

    //         // Hapus file lama setelah database berhasil disimpan
    //         foreach ($oldPaths as $oldPath) {
    //             Storage::disk('local')->delete($oldPath);
    //         }
    //     }
    // }





    public function uploadAttachmentFromPath(
        int $objectId,
        string $filePath,
        string $keywords
    ): array {

        $absolutePath = Storage::disk('local')->path($filePath);

        if (!is_file($absolutePath)) {
            throw new RuntimeException(
                "File attachment tidak ditemukan: {$absolutePath}"
            );
        }

        $file = fopen($absolutePath, 'rb');

        if ($file === false) {
            throw new RuntimeException(
                "File tidak dapat dibuka: {$filePath}"
            );
        }

        try {

            $url = $this->layerUrl()
                . '/'
                . $objectId
                . '/addAttachment';

            $response = Http::timeout(120)
                ->attach(
                    'attachment',
                    $file,
                    basename($absolutePath)
                )
                ->post($url, $this->parameters([
                    'f' => 'json',
                    'keywords' => $keywords,
                ]));

            if (!$response->successful()) {
                throw new RuntimeException(
                    'HTTP Error ' . $response->status()
                        . ': ' . $response->body()
                );
            }

            $data = $response->json();

            if (isset($data['error'])) {
                throw new RuntimeException(
                    $data['error']['message']
                        ?? 'ArcGIS attachment error.'
                );
            }

            $result = $data['addAttachmentResult'] ?? null;

            if (!$result || !($result['success'] ?? false)) {
                throw new RuntimeException(
                    $result['error']['description']
                        ?? 'Upload attachment gagal.'
                );
            }

            return $result;
        } finally {

            if (is_resource($file)) {
                fclose($file);
            }
        }
    }

    public function deleteAttachment(
        int $objectId,
        int $attachmentId
    ): array {
        $url = $this->layerUrl()
            . '/'
            . $objectId
            . '/deleteAttachments';

        $response = Http::asForm()
            ->timeout(120)
            ->post($url, $this->parameters([
                'f' => 'json',
                'attachmentIds' => (string) $attachmentId,
            ]));

        if (!$response->successful()) {
            throw new RuntimeException($response->body());
        }

        $data = $response->json();

        if (isset($data['error'])) {
            throw new RuntimeException(
                $data['error']['message'] ?? 'Gagal menghapus attachment.'
            );
        }

        $result = $data['deleteAttachmentResults'][0] ?? null;

        if (!$result || !($result['success'] ?? false)) {
            throw new RuntimeException(
                $result['error']['description'] ?? 'Delete attachment gagal.'
            );
        }

        return $result;
    }
    public function getAttachments(int $objectId): array
    {
        $url = $this->layerUrl() . '/queryAttachments';

        $response = Http::get($url, $this->parameters([
            'f' => 'json',
            'objectIds' => (string) $objectId,
            'returnMetadata' => 'true',
        ]));

        if (!$response->successful()) {
            throw new RuntimeException($response->body());
        }

        $data = $response->json();

        if (isset($data['error'])) {
            throw new RuntimeException(
                $data['error']['message'] ?? 'Gagal membaca attachment.'
            );
        }

        return $data['attachmentGroups'][0]['attachmentInfos'] ?? [];
    }
}
