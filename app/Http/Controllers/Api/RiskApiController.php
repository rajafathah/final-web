<?php

namespace App\Http\Controllers\Api;

use App\Models\Country;
use App\Services\ExternalApiService;
use App\Services\RiskIntelligenceService;
use Illuminate\Http\JsonResponse;

class RiskApiController extends ApiController
{
    protected ExternalApiService $apiService;
    protected RiskIntelligenceService $riskService;

    /**
     * Dependency injection untuk ExternalApiService dan RiskIntelligenceService.
     *
     * @param ExternalApiService $apiService
     * @param RiskIntelligenceService $riskService
     */
    public function __construct(ExternalApiService $apiService, RiskIntelligenceService $riskService)
    {
        $this->apiService = $apiService;
        $this->riskService = $riskService;
    }

    /**
     * Mengambil status risiko real-time dan menyimpannya ke tabel risk_scores.
     * GET /api/risk?country_iso={iso_code}
     *
     * @return JsonResponse
     */
    public function show(): JsonResponse
    {
        try {
            $iso = request('country_iso');

            if (!$iso) {
                return $this->sendError('Query parameter country_iso is required.', [], 400);
            }

            $country = Country::where('iso_code', strtoupper($iso))->first();

            if (!$country) {
                return $this->sendError('Country not found', [], 404);
            }

            // 1. Ambil data cuaca dari port pertama
            $port = $country->ports()->first();
            $weatherData = $port
                ? $this->apiService->getWeatherData($port->latitude, $port->longitude)
                : $this->apiService->getWeatherData(0.0, 0.0);

            // 2. Ambil data inflasi World Bank
            $economicData = $this->apiService->getEconomicData($country->iso_code);

            // 3. Ambil berita & hitung rata-rata persentase negatif sentimen
            $newsData = $this->apiService->getNewsData($country->name);
            $articles = $newsData['articles'] ?? [];
            $totalNegative = 0.0;
            $count = count($articles);

            foreach ($articles as $article) {
                $text = ($article['title'] ?? '') . ' ' . ($article['description'] ?? '');
                $sentiment = $this->riskService->analyzeSentiment($text);
                $totalNegative += $sentiment['negative_percentage'];
            }

            $averageNegative = $count > 0 ? ($totalNegative / $count) : 0.0;

            // 4. Tentukan volatilitas mata uang default/fallback
            $currencyData = [
                'volatility_score' => 25.0, // Default volatilitas mata uang sedang
            ];

            // 5. Kalkulasi Weighted Risk Score menggunakan RiskIntelligenceService
            $riskAssessment = $this->riskService->calculateRiskScore(
                $weatherData,
                $economicData,
                $currencyData,
                ['negative_percentage' => $averageNegative]
            );

            // 6. Rekam hasil kalkulasi ke tabel risk_scores di database
            $country->riskScores()->create([
                'weather_score' => $riskAssessment['breakdown']['weather_risk'],
                'inflation_score' => $riskAssessment['breakdown']['inflation_risk'],
                'exchange_rate_score' => $riskAssessment['breakdown']['currency_risk'],
                'news_sentiment_score' => $riskAssessment['breakdown']['political_risk'],
                'total_risk_score' => $riskAssessment['total_risk_score'],
                'calculated_at' => now(),
            ]);

            $data = [
                'country_name' => $country->name,
                'iso_code' => $country->iso_code,
                'weather_details' => $weatherData,
                'economic_details' => $economicData,
                'average_news_negative_sentiment' => round($averageNegative, 2),
                'risk_assessment' => $riskAssessment,
            ];

            return $this->sendResponse($data);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to calculate and store risk intelligence data: ' . $e->getMessage(), [], 500);
        }
    }
}
