<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/**
 * RajaOngkirService
 *
 * Wraps the RajaOngkir Starter (free) API.
 * Starter tier supports: JNE, TIKI, POS.
 *
 * @see https://rajaongkir.com/dokumentasi/starter
 */
class RajaOngkirService
{
    protected string $baseUrl  = 'https://api.rajaongkir.com/starter';
    protected string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.rajaongkir.api_key');
    }

    /**
     * Get list of provinces.
     */
    public function getProvinces(): array
    {
        $response = Http::withHeaders(['key' => $this->apiKey])
            ->get("{$this->baseUrl}/province");

        return $response->json('rajaongkir.results', []);
    }

    /**
     * Get list of cities, optionally filtered by province_id.
     */
    public function getCities(?string $provinceId = null): array
    {
        $params = $provinceId ? ['province' => $provinceId] : [];

        $response = Http::withHeaders(['key' => $this->apiKey])
            ->get("{$this->baseUrl}/city", $params);

        return $response->json('rajaongkir.results', []);
    }

    /**
     * Calculate shipping cost.
     *
     * @param  string  $origin      RajaOngkir city_id of the seller's origin city
     * @param  string  $destination RajaOngkir city_id of the buyer's destination city
     * @param  int     $weight      Total weight in grams
     * @param  string  $courier     'jne' | 'tiki' | 'pos'
     */
    public function getCost(string $origin, string $destination, int $weight, string $courier): array
    {
        $response = Http::withHeaders(['key' => $this->apiKey])
            ->post("{$this->baseUrl}/cost", [
                'origin'      => $origin,
                'destination' => $destination,
                'weight'      => $weight,
                'courier'     => $courier,
            ]);

        return $response->json('rajaongkir.results', []);
    }
}
