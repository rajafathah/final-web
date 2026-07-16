<?php

namespace App\Http\Controllers\Api;

use App\Models\Country;
use App\Services\ExternalApiService;
use App\Services\RiskIntelligenceService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class NewsApiController extends ApiController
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
     * Mengambil berita, menganalisis sentimen, dan menyimpannya di news_cache.
     * GET /api/news?country_iso={iso_code}
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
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

            // 1. Ambil data berita mentah dari GNews API
            $newsData = $this->apiService->getNewsData($country->name);
            $articles = $newsData['articles'] ?? [];

            // 2. Hapus data cache lama untuk negara tersebut agar tabel tetap ramping & up-to-date
            $country->newsCaches()->delete();

            $processedArticles = [];

            // 3. Proses sentimen per artikel berita & simpan hasil ke DB
            foreach ($articles as $article) {
                $title = $article['title'] ?? '';
                $description = $article['description'] ?? '';
                $textToAnalyze = $title . ' ' . $description;

                // Hitung analisis sentimen
                $sentiment = $this->riskService->analyzeSentiment($textToAnalyze);

                // Hitung net sentiment score (skor bersih: positif - negatif)
                $netSentimentScore = $sentiment['positive_percentage'] - $sentiment['negative_percentage'];

                // Format published_at secara aman
                $publishedAt = isset($article['publishedAt'])
                    ? Carbon::parse($article['publishedAt'])
                    : now();

                // Simpan ke database
                $country->newsCaches()->create([
                    'title' => Str::limit($title, 255),
                    'source' => $article['source']['name'] ?? 'Unknown',
                    'url' => $article['url'] ?? '',
                    'sentiment_score' => $netSentimentScore,
                    'sentiment_label' => $sentiment['label'],
                    'published_at' => $publishedAt,
                ]);

                // Tambahkan ke output respons
                $processedArticles[] = [
                    'title' => $title,
                    'source' => $article['source']['name'] ?? 'Unknown',
                    'url' => $article['url'] ?? '',
                    'published_at' => $publishedAt->toIso8601String(),
                    'sentiment' => $sentiment,
                ];
            }

            $data = [
                'country_name' => $country->name,
                'iso_code' => $country->iso_code,
                'articles' => $processedArticles,
            ];

            return $this->sendResponse($data);
        } catch (\Throwable $e) {
            return $this->sendError('Failed to fetch and analyze news: ' . $e->getMessage(), [], 500);
        }
    }
}
