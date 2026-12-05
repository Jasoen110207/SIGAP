<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class SigapMlService
{
    public function predict(array $payload): array
    {
        $url = rtrim(config('services.sigap_ml.url'), '/');
        $apiKey = config('services.sigap_ml.key');

        if (empty($url) || empty($apiKey)) {
            throw new RuntimeException(
                'Konfigurasi SIGAP ML API belum lengkap.'
            );
        }

        $response = Http::acceptJson()
            ->withHeaders([
                'X-API-Key' => $apiKey,
            ])
            ->timeout(30)
            ->post($url . '/predict', $payload);

        if (!$response->successful()) {
            throw new RuntimeException(
                'SIGAP ML API gagal: HTTP ' . $response->status()
            );
        }

        return $response->json();
    }
}
