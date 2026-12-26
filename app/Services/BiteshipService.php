<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BiteshipService
{
    private string $apiKey;
    private string $baseUrl;
    private string $originPostalCode;
    private ?string $originAreaId;
    private string $couriers;

    public function __construct()
    {
        $this->apiKey           = (string) config('services.biteship.api_key');
        $this->baseUrl          = rtrim((string) config('services.biteship.base_url'), '/');
        $this->originPostalCode = (string) config('services.biteship.origin_postal_code');
        $this->originAreaId     = config('services.biteship.origin_area_id');
        $this->couriers         = (string) config('services.biteship.couriers');
    }

    /**
     * Cari wilayah (kecamatan/kota/kode pos) untuk mendapatkan area_id.
     */
    public function searchAreas(string $query): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
            'Accept'        => 'application/json',
        ])->timeout(15)->get("{$this->baseUrl}/v1/maps/areas", [
            'countries' => 'ID',
            'input'     => $query,
            'type'      => 'single',
        ]);

        if ($response->failed()) {
            Log::error('Biteship Search Area Error', [
                'status' => $response->status(),
                'body'   => $response->json(),
            ]);

            return [];
        }

        return $response->json('areas', []);
    }

    /**
     * Ambil daftar tarif ongkir berdasarkan destination_area_id.
     */
    public function getRatesByAreaId(string $destinationAreaId, array $items): array
    {
        $payload = [
            'destination_area_id' => $destinationAreaId,
            'couriers'            => $this->couriers,
            'items'               => $items,
        ];

        // Pakai origin_area_id jika sudah diset di .env, fallback ke origin_postal_code
        if (!empty($this->originAreaId)) {
            $payload['origin_area_id'] = $this->originAreaId;
        } else {
            $payload['origin_postal_code'] = (int) $this->originPostalCode;
        }

        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
            'Content-Type'  => 'application/json',
        ])->timeout(15)->post("{$this->baseUrl}/v1/rates/couriers", $payload);

        if ($response->failed()) {
            Log::error('Biteship Rates Error', [
                'status' => $response->status(),
                'body'   => $response->json(),
            ]);

            return [];
        }

        return $response->json('pricing', []);
    }

    /**
     * Buat order pengiriman baru di Biteship untuk mendapatkan order_id dan resi (waybill_id).
     */
    public function createOrder(array $payload): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
            'Content-Type'  => 'application/json',
            'Accept'        => 'application/json',
        ])->timeout(20)->post("{$this->baseUrl}/v1/orders", $payload);

        if ($response->failed()) {
            Log::error('Biteship Create Order Error', [
                'status'  => $response->status(),
                'body'    => $response->json(),
                'payload' => $payload,
            ]);

            $error = $response->json('error') ?? $response->body();
            throw new \RuntimeException('Biteship Order API gagal: ' . (is_string($error) ? $error : json_encode($error)));
        }

        return $response->json();
    }

    /**
     * Ambil detail / sinkronisasi status dan resi order dari Biteship.
     */
    public function getOrder(string $orderId): array
    {
        $response = Http::withHeaders([
            'Authorization' => $this->apiKey,
            'Accept'        => 'application/json',
        ])->timeout(15)->get("{$this->baseUrl}/v1/orders/{$orderId}");

        if ($response->failed()) {
            Log::error('Biteship Get Order Error', [
                'status'   => $response->status(),
                'order_id' => $orderId,
                'body'     => $response->json(),
            ]);

            $error = $response->json('error') ?? $response->body();
            throw new \RuntimeException('Gagal mengambil status order Biteship: ' . (is_string($error) ? $error : json_encode($error)));
        }

        return $response->json();
    }
}