<?php

namespace App\Http\Controllers\Api;

use App\Models\Country;
use App\Services\ExternalApiService;
use Illuminate\Http\JsonResponse;

class CountryApiController extends ApiController
{
    protected ExternalApiService $apiService;

    /**
     * Dependency injection untuk ExternalApiService.
     *
     * @param ExternalApiService $apiService
     */
    public function __construct(ExternalApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    /**
     * Mengembalikan daftar semua negara dari database.
     * GET /api/countries
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $countries = Country::all(['id', 'name', 'iso_code', 'currency_code']);

            return $this->sendResponse($countries);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to retrieve countries: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Mengembalikan detail lengkap negara (gabungan DB lokal, REST Countries, World Bank, dan Open-Meteo).
     * GET /api/countries/{iso_code}
     *
     * @param string $iso_code
     * @return JsonResponse
     */
    public function show(string $iso_code): JsonResponse
    {
        try {
            $country = Country::where('iso_code', strtoupper($iso_code))->first();

            if (!$country) {
                return $this->sendError('Country not found', [], 404);
            }

            // Ambil data eksternal secara paralel/sekuensial ter-caching
            $details = $this->apiService->getCountryDetails($country->iso_code);
            $economic = $this->apiService->getEconomicData($country->iso_code);

            // Dapatkan cuaca dari port pertama negara tersebut (jika ada) sebagai representasi cuaca pesisir/logistik
            $port = $country->ports()->first();
            if ($port) {
                $weather = $this->apiService->getWeatherData($port->latitude, $port->longitude);
            } else {
                // Koordinat default (misal: 0, 0) jika tidak memiliki pelabuhan lokal di database
                $weather = $this->apiService->getWeatherData(0.0, 0.0);
            }

            $data = [
                'id' => $country->id,
                'name' => $country->name,
                'iso_code' => $country->iso_code,
                'currency_code' => $country->currency_code,
                'details' => $details,
                'economic' => $economic,
                'weather' => $weather,
            ];

            return $this->sendResponse($data);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to retrieve country details: ' . $e->getMessage(), [], 500);
        }
    }
}
