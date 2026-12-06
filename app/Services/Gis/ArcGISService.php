<?php

namespace App\Services\Gis;

use App\Models\ArcGISConnection;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ArcGISService
{
    private function getAccessToken(): string
    {
        return app(\App\Services\ArcGIS\ArcGISAuthService::class)
            ->getAccessToken();
    }

    private function getUsername(): string
    {
        $connection = ArcGISConnection::where(
            'username',
            'bioramagunanusantara'
        )->latest('id')->first();

        if (!$connection || !$connection->username) {
            throw new RuntimeException(
                'Username ArcGIS tidak ditemukan.'
            );
        }

        return $connection->username;
    }

    private function portalUrl(): string
    {
        return rtrim(
            config('services.arcgis.portal'),
            '/'
        );
    }

    // ==========================================
    // 1. UPLOAD ITEM
    // ==========================================

    public function uploadItem(
        string $filePath,
        array $metadata
    ): array {

        if (!is_file($filePath)) {
            throw new RuntimeException(
                'File yang akan diupload tidak ditemukan.'
            );
        }

        $url = $this->portalUrl()
            . '/sharing/rest/content/users/'
            . $this->getUsername()
            . '/addItem';

        $response = Http::timeout(300)
            ->attach(
                'file',
                file_get_contents($filePath),
                basename($filePath)
            )
            ->post($url, [
                'f' => 'json',
                'token' => $this->getAccessToken(),
                'title' => $metadata['title'],
                'type' => $metadata['type'],
                'tags' => 'GIS, Irigasi, Laravel',
                'description' => 'Data GIS hasil upload aplikasi.',
            ]);

        $data = $response->json();
        if (
            !$response->successful() ||
            !is_array($data) ||
            !empty($data['error']) ||
            empty($data['id'])
        ) {
            throw new RuntimeException(
                'Upload item ArcGIS gagal: ' . json_encode($data)
            );
        }

        return $data;
    }

    // ==========================================
    // 2. PUBLISH HOSTED FEATURE LAYER
    // ==========================================



    public function publishItem(string $itemId): array
    {
        $url = $this->portalUrl()
            . '/sharing/rest/content/users/'
            . $this->getUsername()
            . '/publish';

        $publishParameters = [
            'name' => 'GIS_Irigasi_' . $itemId,
            'layerInfo' => [
                'name' => 'Layer Irigasi',
                'capabilities' => 'Query',
            ],
        ];

        $response = Http::asForm()
            ->timeout(300)
            ->post($url, [
                'f' => 'json',
                'token' => $this->getAccessToken(),
                'itemID' => $itemId,
                'filetype' => 'geojson',
                'publishParameters' => json_encode($publishParameters),
            ]);

        $data = $response->json();

        if (
            !$response->successful() ||
            !is_array($data) ||
            !empty($data['error'])
        ) {
            throw new RuntimeException(
                'Publish Feature Layer gagal: ' . json_encode($data)
            );
        }

        // Respons publish langsung
        if (!empty($data['services'][0]['serviceurl'])) {
            $service = $data['services'][0];

            if (empty($service['serviceItemId'])) {
                throw new RuntimeException(
                    'Service Item ID tidak ditemukan: ' . json_encode($data)
                );
            }

            return [
                'serviceItemId' => $service['serviceItemId'],
                'serviceUrl' => $service['serviceurl'],
                'sourceItemId' => $itemId,
            ];
        }

        // Respons asynchronous
        if (!empty($data['services'][0]['jobId'])) {
            throw new RuntimeException(
                'Publish masih berjalan asynchronous. Job ID: ' .
                    $data['services'][0]['jobId']
            );
        }

        throw new RuntimeException(
            'Format respons publish ArcGIS tidak dikenali: ' .
                json_encode($data)
        );
    }


    // ==========================================
    // 3. CEK FEATURE SERVICE
    // ==========================================

    public function getFeatureService(
        string $serviceUrl
    ): array {

        $response = Http::timeout(60)->get(
            rtrim($serviceUrl, '/'),
            [
                'f' => 'json',
                'token' => $this->getAccessToken(),
            ]
        );

        $data = $response->json();

        if (
            !$response->successful() ||
            !is_array($data) ||
            !empty($data['error'])
        ) {
            throw new RuntimeException(
                'Gagal memeriksa Feature Service: ' .
                    json_encode($data)
            );
        }

        return $data;
    }

    // ==========================================
    // 4. HAPUS ITEM ARCGIS
    // ==========================================

    public function deleteItem(string $itemId): array
    {
        $url = $this->portalUrl()
            . '/sharing/rest/content/users/'
            . $this->getUsername()
            . '/items/' . $itemId . '/delete';

        $response = Http::asForm()
            ->timeout(60)
            ->post($url, [
                'f' => 'json',
                'token' => $this->getAccessToken(),
            ]);

        $data = $response->json();

        if (
            !$response->successful() ||
            empty($data['success'])
        ) {
            throw new RuntimeException(
                'Gagal menghapus item ArcGIS: ' .
                    json_encode($data)
            );
        }

        return $data;
    }
}
