<?php

namespace App\Services\ArcGIS;

use App\Models\ArcGISConnection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class ArcGISAuthService
{
    public function getAccessToken(): string
    {
        $connection = ArcGISConnection::latest('id')->first();

        if (!$connection || !$connection->access_token) {
            throw new RuntimeException(
                'Koneksi ArcGIS belum tersedia.'
            );
        }

        // Refresh jika token sudah atau hampir kedaluwarsa
        if (
            !$connection->expires_at ||
            now()->greaterThanOrEqualTo(
                $connection->expires_at->copy()->subMinutes(2)
            )
        ) {
            return $this->refreshAccessToken($connection);
        }

        return Crypt::decryptString($connection->access_token);
    }

    public function getSharedAccessToken(): ?string
    {

        $connection = $this->getSharedConnection();
        logger()->info('DEBUG ARCGIS CONNECTION', [
            'found' => (bool) $connection,
            'id' => $connection?->id,
            'username' => $connection?->username,
            'has_access_token' => ! empty($connection?->access_token),
            'has_refresh_token' => ! empty($connection?->refresh_token),
            'expires_at' => $connection?->expires_at,
        ]);

        if (! $connection) {
            logger()->error('Koneksi ArcGIS tidak ditemukan');

            return null;
        }

        try {

            // Access token masih berlaku
            if (
                $connection->access_token &&
                $connection->expires_at &&
                now()->lt(
                    $connection->expires_at->copy()->subMinutes(2)
                )
            ) {
                return Crypt::decryptString(
                    $connection->access_token
                );
            }

            // Pastikan refresh token tersedia
            if (! $connection->refresh_token) {
                logger()->error('Refresh token ArcGIS tidak tersedia');

                return null;
            }

            return Cache::lock(
                'arcgis-token-refresh',
                15
            )->block(10, function () {

                // Ambil koneksi YANG SAMA lagi setelah lock
                $connection = $this->getSharedConnection();
                if (! $connection) {
                    return null;
                }

                // Cek lagi, mungkin request lain sudah refresh token
                if (
                    $connection->access_token &&
                    $connection->expires_at &&
                    now()->lt(
                        $connection->expires_at->copy()->subMinutes(2)
                    )
                ) {
                    return Crypt::decryptString(
                        $connection->access_token
                    );
                }

                if (! $connection->refresh_token) {
                    return null;
                }

                $refreshToken = Crypt::decryptString(
                    $connection->refresh_token
                );

                $response = Http::asForm()
                    ->timeout(20)
                    ->post(
                        config('services.arcgis.portal').
                            '/sharing/rest/oauth2/token',
                        [
                            'client_id' => config('services.arcgis.client_id'),

                            'client_secret' => config('services.arcgis.client_secret'),

                            'grant_type' => 'refresh_token',

                            'refresh_token' => $refreshToken,

                            'f' => 'json',
                        ]
                    );

                $data = $response->json();

                if (
                    ! $response->successful() ||
                    isset($data['error']) ||
                    empty($data['access_token'])
                ) {
                    logger()->error(
                        'ArcGIS token refresh gagal',
                        [
                            'response' => $data,
                        ]
                    );

                    return null;
                }

                $connection->update([
                    'access_token' => Crypt::encryptString(
                        $data['access_token']
                    ),

                    'refresh_token' => ! empty($data['refresh_token'])
                        ? Crypt::encryptString(
                            $data['refresh_token']
                        )
                        : $connection->refresh_token,

                    'expires_at' => now()->addSeconds(
                        $data['expires_in'] ?? 1800
                    ),
                ]);

                return $data['access_token'];
            });
        } catch (\Throwable $e) {

            logger()->error('ArcGIS connection error', [
                'message' => $e->getMessage(),
            ]);

            return null;
        }
    }

    public function getSharedConnection(): ?ArcGISConnection
    {
        return ArcGISConnection::query()->where('username', 'bioramagunanusantara')->latest('id')->first();
    }

    /**
     * Refresh access token menggunakan refresh token ArcGIS
     */
    private function refreshAccessToken(
        ArcGISConnection $connection
    ): string {

        if (!$connection->refresh_token) {
            throw new RuntimeException(
                'Refresh token tidak tersedia. Silakan login ulang ke ArcGIS.'
            );
        }
        $clientId = config('services.arcgis.client_id');
        $clientSecret = config('services.arcgis.client_secret');

        if (empty($clientId) || empty($clientSecret)) {
            throw new RuntimeException(
                'ArcGIS Client ID atau Client Secret kosong.'
            );
        }
        $refreshToken = Crypt::decryptString(
            $connection->refresh_token
        );

        logger()->info('ArcGIS Refresh Token Request', [
            'portal' => config('services.arcgis.portal'),
            'client_id_filled' => !empty($clientId),
            'client_secret_filled' => !empty($clientSecret),
            'refresh_token_filled' => !empty($refreshToken),
        ]);
        $response = Http::asForm()
            ->connectTimeout(30)
            ->timeout(60)
            ->retry(2, 1000)
            ->post(
                rtrim(config('services.arcgis.portal'), '/')
                    . '/sharing/rest/oauth2/token',
                [
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $refreshToken,
                    'f' => 'json',
                ]
            );

        $data = $response->json();

        if (
            !$response->successful() ||
            empty($data['access_token'])
        ) {
            throw new RuntimeException(
                'Gagal refresh token ArcGIS: ' .
                    ($data['error_description']
                        ?? $data['error']['message']
                        ?? $data['error']
                        ?? 'Respons ArcGIS tidak valid.')
            );
        }

        // Simpan access token baru
        $connection->access_token = Crypt::encryptString(
            $data['access_token']
        );

        // Perbarui refresh token jika ArcGIS mengembalikan token baru
        if (!empty($data['refresh_token'])) {
            $connection->refresh_token = Crypt::encryptString(
                $data['refresh_token']
            );
        }

        $connection->expires_at = now()->addSeconds(
            $data['expires_in'] ?? 1800
        );

        $connection->save();

        return $data['access_token'];
    }
}
