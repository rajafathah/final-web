<?php

namespace App\Http\Controllers\Api;

use App\Models\Airport;
use Illuminate\Http\JsonResponse;

class AirportApiController extends ApiController
{
    /**
     * Mengambil daftar bandara dari database dengan pencarian, filter, dan pagination.
     * GET /api/airports?search={query}&country_id={id}
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $query = Airport::query();

            // Filter Pencarian Nama Bandara
            if ($search = request('search')) {
                $query->where('name', 'like', "%{$search}%");
            }

            // Filter Berdasarkan Negara
            if ($countryId = request('country_id')) {
                $query->where('country_id', $countryId);
            }

            // Load relasi country untuk detail informasi
            if (request()->has('page') || request()->has('per_page')) {
                $airports = $query->with('country')->paginate(request('per_page', 15));
            } else {
                $airports = $query->with('country')->get();
            }

            return $this->sendResponse($airports);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to retrieve airports data: ' . $e->getMessage(), [], 500);
        }
    }
}
