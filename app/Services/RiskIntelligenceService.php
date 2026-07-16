<?php

namespace App\Services;

use App\Models\NegativeWord;
use App\Models\PositiveWord;
use Illuminate\Support\Facades\Cache;

class RiskIntelligenceService
{
    /**
     * Melakukan analisis sentimen berbasis leksikon terhadap teks berita/artikel.
     * Caching dilakukan pada kamus kata positif & negatif selama 24 jam.
     *
     * @param string $text
     * @return array
     */
    public function analyzeSentiment(string $text): array
    {
        // 1. Ambil kamus kata positif dan negatif dari cache atau database
        $positiveWords = Cache::remember('lexicon_positive_words', 86400, function () {
            return PositiveWord::pluck('word')->toArray();
        });

        $negativeWords = Cache::remember('lexicon_negative_words', 86400, function () {
            return NegativeWord::pluck('word')->toArray();
        });

        // 2. Pembersihan teks (case-insensitive & hapus tanda baca)
        $cleanText = preg_replace('/[^\w\s]/u', '', strtolower($text));
        
        // Tokenisasi teks menjadi kata-kata individual
        $words = preg_split('/\s+/', $cleanText, -1, PREG_SPLIT_NO_EMPTY);

        // Jika teks kosong, kembalikan sentimen netral secara default
        if (empty($words)) {
            return [
                'positive_percentage' => 0.0,
                'neutral_percentage' => 100.0,
                'negative_percentage' => 0.0,
                'label' => 'Neutral',
            ];
        }

        $positiveScore = 0;
        $negativeScore = 0;

        // 3. Hitung kecocokan kata leksikon
        foreach ($words as $word) {
            if (in_array($word, $positiveWords, true)) {
                $positiveScore++;
            }
            if (in_array($word, $negativeWords, true)) {
                $negativeScore++;
            }
        }

        $totalMatches = $positiveScore + $negativeScore;

        $positivePercentage = 0.0;
        $negativePercentage = 0.0;
        $neutralPercentage = 100.0;
        $label = 'Neutral';

        // 4. Formulasi persentase dengan pembobotan netral yang logis
        if ($totalMatches > 0) {
            $diff = abs($positiveScore - $negativeScore);

            if ($diff === 0) {
                // Sentimen seimbang (misal: 2 kata positif, 2 kata negatif)
                $neutralPercentage = 50.0;
                $positivePercentage = 25.0;
                $negativePercentage = 25.0;
                $label = 'Neutral';
            } else {
                $posRatio = $positiveScore / $totalMatches;
                $negRatio = $negativeScore / $totalMatches;

                // Dinamis: semakin dekat jumlah kata positif & negatif, porsi netral semakin dominan (maksimal 50%)
                $neutralPercentage = (1.0 - ($diff / $totalMatches)) * 50.0;

                $positivePercentage = $posRatio * (100.0 - $neutralPercentage);
                $negativePercentage = $negRatio * (100.0 - $neutralPercentage);

                if ($positiveScore > $negativeScore) {
                    $label = 'Positive';
                } else {
                    $label = 'Negative';
                }
            }
        }

        return [
            'positive_percentage' => round($positivePercentage, 2),
            'neutral_percentage' => round($neutralPercentage, 2),
            'negative_percentage' => round($negativePercentage, 2),
            'label' => $label,
        ];
    }

    /**
     * Menghitung skor risiko global (0-100) menggunakan Weighted Risk Model.
     * Mengelompokkan status menjadi Low Risk, Medium Risk, dan High Risk.
     *
     * @param array $weatherData
     * @param array $economicData
     * @param array $currencyData
     * @param array $sentimentData
     * @return array
     */
    public function calculateRiskScore(
        array $weatherData,
        array $economicData,
        array $currencyData,
        array $sentimentData
    ): array {
        // --- 1. WEATHER RISK (Bobot: 30%) ---
        // Parameter: temperature, precipitation, windspeed, weathercode
        $temp = (float)($weatherData['temperature'] ?? 25.0);
        $precip = (float)($weatherData['precipitation'] ?? 0.0);
        $wind = (float)($weatherData['windspeed'] ?? 0.0);
        $wmoCode = (int)($weatherData['weathercode'] ?? 0);

        // A. Temperature Risk (Suhu ekstrem di bawah 15C atau di atas 30C)
        if ($temp < 15.0) {
            $tempRisk = min(100.0, (15.0 - $temp) * 10.0);
        } elseif ($temp > 30.0) {
            $tempRisk = min(100.0, ($temp - 30.0) * 6.67); // 45C = 100% risiko
        } else {
            $tempRisk = 0.0;
        }

        // B. Precipitation Risk (Hujan deras/ekstrem)
        $precipRisk = min(100.0, ($precip / 50.0) * 100.0); // 50mm/jam = 100% risiko

        // C. Windspeed Risk (Kecepatan angin badai)
        $windRisk = min(100.0, ($wind / 60.0) * 100.0); // 60 km/jam = 100% risiko

        // D. Weather Code Risk (Peta Keparahan WMO Weather Codes)
        if ($wmoCode >= 95) {
            $codeRisk = 100.0; // Thunderstorm / badai petir berat
        } elseif ($wmoCode >= 80) {
            $codeRisk = 80.0;  // Rain/snow showers lebat
        } elseif ($wmoCode >= 51) {
            $codeRisk = 40.0;  // Drizzle / hujan ringan
        } elseif ($wmoCode >= 45) {
            $codeRisk = 30.0;  // Fog / kabut tebal
        } else {
            $codeRisk = 0.0;   // Cerah / berawan tipis
        }

        $weatherRisk = ($tempRisk + $precipRisk + $windRisk + $codeRisk) / 4.0;


        // --- 2. INFLATION RISK (Bobot: 20%) ---
        // Parameter: inflation_rate (%) dari World Bank
        $inflation = (float)($economicData['inflation_rate'] ?? 0.0);
        if ($inflation < 0.0) {
            // Deflasi/Stagnasi ekonomi
            $inflationRisk = min(100.0, abs($inflation) * 10.0); // -5% = 50% risiko
        } elseif ($inflation > 20.0) {
            // Hiperinflasi
            $inflationRisk = 100.0;
        } else {
            // Skalakan inflasi 0% - 20% ke risiko 0 - 100
            $inflationRisk = ($inflation / 20.0) * 100.0;
        }


        // --- 3. POLITICAL & NEWS RISK (Bobot: 40%) ---
        // Parameter: Diambil langsung dari nilai negative_percentage hasil analisa sentimen
        $politicalRisk = (float)($sentimentData['negative_percentage'] ?? 0.0);


        // --- 4. CURRENCY RISK (Bobot: 10%) ---
        // Parameter: volatility_score mata uang
        $currencyRisk = (float)($currencyData['volatility_score'] ?? 30.0); // Fallback default moderate risk (30%)


        // --- 5. PERHITUNGAN AKHIR WEIGHTED RISK SCORE ---
        $totalRiskScore = ($weatherRisk * 0.3) + ($inflationRisk * 0.2) + ($politicalRisk * 0.4) + ($currencyRisk * 0.1);
        $totalRiskScore = max(0.0, min(100.0, $totalRiskScore)); // Batasi di rentang 0-100

        // Klasifikasi Status Risiko
        if ($totalRiskScore < 35.0) {
            $classification = 'Low Risk';
        } elseif ($totalRiskScore <= 65.0) {
            $classification = 'Medium Risk';
        } else {
            $classification = 'High Risk';
        }

        return [
            'breakdown' => [
                'weather_risk' => round($weatherRisk, 2),
                'inflation_risk' => round($inflationRisk, 2),
                'political_risk' => round($politicalRisk, 2),
                'currency_risk' => round($currencyRisk, 2),
            ],
            'total_risk_score' => round($totalRiskScore, 2),
            'classification' => $classification,
        ];
    }
}
