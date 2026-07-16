<?php

namespace App\Http\Controllers\Api;

use App\Services\ExternalApiService;
use Illuminate\Http\JsonResponse;

class CurrencyApiController extends ApiController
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
     * Mengambil data kurs mata uang global real-time dari API eksternal ter-cache.
     * GET /api/currency?base={currency_code}
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $base = request('base', 'USD');

            // Ambil kurs mata uang dari Service
            $currencyData = $this->apiService->getExchangeRate(strtoupper($base));

            return $this->sendResponse($currencyData);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to retrieve currency exchange rates: ' . $e->getMessage(), [], 500);
        }
    }
}
