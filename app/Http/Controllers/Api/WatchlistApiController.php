<?php

namespace App\Http\Controllers\Api;

use App\Models\Watchlist;
use App\Models\Country;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class WatchlistApiController extends ApiController
{
    /**
     * Mengambil daftar semua negara yang dipantau (watchlist) oleh user.
     * GET /api/watchlist
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $userId = auth()->id();
            if (!$userId) {
                return $this->sendError('Unauthorized.', [], 401);
            }

            $watchlist = Watchlist::where('user_id', $userId)
                ->with('country')
                ->get();

            return $this->sendResponse($watchlist);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to retrieve watchlist: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Menyimpan negara baru ke dalam daftar pantauan (watchlist) user.
     * POST /api/watchlist
     *
     * @return JsonResponse
     */
    public function store(): JsonResponse
    {
        try {
            $countryId = request('country_id');

            if (!$countryId) {
                return $this->sendError('country_id is required.', [], 400);
            }

            $country = Country::find($countryId);
            if (!$country) {
                return $this->sendError('Country not found.', [], 404);
            }

            $userId = auth()->id();
            if (!$userId) {
                return $this->sendError('Unauthorized.', [], 401);
            }

            // Simpan atau ambil jika sudah ada (firstOrCreate)
            $watchlist = Watchlist::firstOrCreate([
                'user_id' => $userId,
                'country_id' => $countryId,
            ]);

            return $this->sendResponse($watchlist, 'Country added to watchlist successfully.', 201);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to add country to watchlist: ' . $e->getMessage(), [], 500);
        }
    }

    /**
     * Menghapus negara dari daftar pantauan (watchlist) user.
     * DELETE /api/watchlist
     *
     * @return JsonResponse
     */
    public function destroy(): JsonResponse
    {
        try {
            $countryId = request('country_id');

            if (!$countryId) {
                return $this->sendError('country_id is required.', [], 400);
            }

            $userId = auth()->id();
            if (!$userId) {
                return $this->sendError('Unauthorized.', [], 401);
            }

            $deleted = Watchlist::where('user_id', $userId)
                ->where('country_id', $countryId)
                ->delete();

            if ($deleted) {
                return $this->sendResponse([], 'Country removed from watchlist successfully.');
            }

            return $this->sendError('Country not found in watchlist.', [], 404);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to remove country from watchlist: ' . $e->getMessage(), [], 500);
        }
    }
}
