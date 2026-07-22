<?php

namespace App\Http\Controllers\Api;

use App\Models\Port;
use Illuminate\Http\JsonResponse;

class PortApiController extends ApiController
{
    /**
     * Mengambil daftar pelabuhan dari database dengan pencarian, filter, dan pagination.
     * GET /api/ports?search={query}&country_id={id}
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $query = Port::query();

            // Filter Pencarian Nama Pelabuhan
            if ($search = request('search')) {
                $query->where('name', 'like', "%{$search}%");
            }

            // Filter Berdasarkan Negara
            if ($countryId = request('country_id')) {
                $query->where('country_id', $countryId);
            }

            // Load relasi country untuk detail informasi
            if (request()->has('page') || request()->has('per_page')) {
                $ports = $query->with('country')->paginate(request('per_page', 15));
            } else {
                $ports = $query->with('country')->get();
            }

            return $this->sendResponse($ports);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to retrieve ports data: ' . $e->getMessage(), [], 500);
        }
    }
}
