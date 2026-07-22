<?php

namespace App\Services;

use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ExternalApiService
{
    /**
     * Mengambil data cuaca real-time dari Open-Meteo API.
     * Caching TTL: 1 Jam (3600 detik).
     *
     * @param float|string $latitude
     * @param float|string $longitude
     * @return array
     */
    public function getWeatherData(float|string $latitude, float|string $longitude): array
    {
        $cacheKey = "weather_{$latitude}_{$longitude}";
        $fallbackDefault = [
            'temperature' => 0.0,
            'precipitation' => 0.0,
            'windspeed' => 0.0,
            'weathercode' => 0,
        ];

        return $this->fetchWithCache(
            $cacheKey,
            3600,
            function () use ($latitude, $longitude) {
                $response = Http::timeout(5)->get('https://api.open-meteo.com/v1/forecast', [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current' => 'temperature_2m,precipitation,wind_speed_10m,weather_code'
                ]);

                if ($response->failed()) {
                    throw new \Exception("Open-Meteo API returned status code " . $response->status());
                }

                $data = $response->json();

                return [
                    'temperature' => (float)($data['current']['temperature_2m'] ?? 0.0),
                    'precipitation' => (float)($data['current']['precipitation'] ?? 0.0),
                    'windspeed' => (float)($data['current']['wind_speed_10m'] ?? 0.0),
                    'weathercode' => (int)($data['current']['weather_code'] ?? 0),
                    'is_fallback' => false,
                ];
            },
            $fallbackDefault
        );
    }

    /**
     * Mengambil data ekonomi makro (GDP, Inflasi, Populasi) dari World Bank API.
     * Caching TTL: 24 Jam (86400 detik).
     *
     * @param string $countryIsoCode
     * @return array
     */
    public function getEconomicData(string $countryIsoCode): array
    {
        $cacheKey = "economic_{$countryIsoCode}";

        $countryRecord = \App\Models\Country::where('iso_code', strtoupper($countryIsoCode))->first();

        $fallbackDefault = [
            'gdp' => ($countryRecord && $countryRecord->gdp > 0) ? (float)$countryRecord->gdp : 50000000000.0,
            'inflation_rate' => ($countryRecord && $countryRecord->inflation !== null) ? (float)$countryRecord->inflation : 2.50,
            'population' => ($countryRecord && $countryRecord->population > 0) ? (int)$countryRecord->population : 10000000,
        ];

        return $this->fetchWithCache(
            $cacheKey,
            86400,
            function () use ($countryIsoCode, $fallbackDefault, $countryRecord) {
                // Eksekusi request API World Bank secara paralel dengan timeout singkat & SSL bypass
                $responses = Http::pool(fn (Pool $pool) => [
                    $pool->as('gdp')->withoutVerifying()->timeout(3)->get("https://api.worldbank.org/v2/country/{$countryIsoCode}/indicator/NY.GDP.MKTP.CD", ['format' => 'json', 'mrnev' => 1]),
                    $pool->as('inflation')->withoutVerifying()->timeout(3)->get("https://api.worldbank.org/v2/country/{$countryIsoCode}/indicator/FP.CPI.TOTL.ZG", ['format' => 'json', 'mrnev' => 1]),
                    $pool->as('population')->withoutVerifying()->timeout(3)->get("https://api.worldbank.org/v2/country/{$countryIsoCode}/indicator/SP.POP.TOTL", ['format' => 'json', 'mrnev' => 1]),
                ]);

                $gdpResponse = $responses['gdp'];
                $inflationResponse = $responses['inflation'];
                $populationResponse = $responses['population'];

                if ($gdpResponse->failed() || $inflationResponse->failed() || $populationResponse->failed()) {
                    throw new \Exception("One or more World Bank API requests failed.");
                }

                $gdpData = $gdpResponse->json();
                $inflationData = $inflationResponse->json();
                $populationData = $populationResponse->json();

                // Parsing respons terstruktur World Bank
                $gdp = (isset($gdpData[1]) && is_array($gdpData[1]) && isset($gdpData[1][0]['value']) && $gdpData[1][0]['value'] > 0)
                    ? (float)$gdpData[1][0]['value']
                    : $fallbackDefault['gdp'];

                $inflation = (isset($inflationData[1]) && is_array($inflationData[1]) && isset($inflationData[1][0]['value']))
                    ? (float)$inflationData[1][0]['value']
                    : $fallbackDefault['inflation_rate'];

                $population = (isset($populationData[1]) && is_array($populationData[1]) && isset($populationData[1][0]['value']) && $populationData[1][0]['value'] > 0)
                    ? (int)$populationData[1][0]['value']
                    : $fallbackDefault['population'];

                // Update database lokal jika data valid didapat
                if ($countryRecord && ($gdp > 0 || $inflation > 0)) {
                    $countryRecord->update([
                        'gdp' => $gdp,
                        'inflation' => $inflation,
                        'population' => $population,
                    ]);
                }

                return [
                    'gdp' => $gdp,
                    'inflation_rate' => $inflation,
                    'population' => $population,
                    'is_fallback' => false,
                ];
            },
            $fallbackDefault
        );
    }

    /**
     * Mengambil detail resmi negara dari REST Countries API.
     * Caching TTL: 24 Jam (86400 detik).
     *
     * @param string $countryIsoCode
     * @return array
     */
    public function getCountryDetails(string $countryIsoCode): array
    {
        $cacheKey = "country_details_{$countryIsoCode}";

        // Ambil data negara lokal dari DB untuk menyusun fallback bendera yang kuat
        $countryRecord = \App\Models\Country::where('iso_code', $countryIsoCode)->first();
        $iso2 = $countryRecord ? strtolower($countryRecord->iso2_code) : '';
        $fallbackFlagUrl = $iso2 ? "https://flagcdn.com/w80/{$iso2}.png" : "";

        $fallbackDefault = [
            'official_name' => $countryRecord ? $countryRecord->name : '',
            'region' => 'Global',
            'flag_url' => $fallbackFlagUrl,
            'currencies' => [$countryRecord ? $countryRecord->currency_code : 'USD' => ['name' => $countryRecord ? $countryRecord->currency_code : 'USD']],
            'languages' => [],
        ];

        return $this->fetchWithCache(
            $cacheKey,
            86400,
            function () use ($countryIsoCode, $fallbackFlagUrl) {
                // Memanggil REST Countries API tanpa verifikasi SSL secara ketat
                $response = Http::withoutVerifying()->timeout(5)->get("https://restcountries.com/v3.1/alpha/{$countryIsoCode}");

                if ($response->failed()) {
                    throw new \Exception("REST Countries API returned status code " . $response->status());
                }

                $data = $response->json();

                // Deteksi jika API mengembalikan respons error deprecation
                if (isset($data['success']) && $data['success'] === false) {
                    throw new \Exception("REST Countries API is deprecated or blocked.");
                }

                $country = $data[0] ?? null;

                if (!$country) {
                    throw new \Exception("No country details found for ISO code: {$countryIsoCode}");
                }

                return [
                    'official_name' => $country['name']['official'] ?? '',
                    'region' => $country['region'] ?? '',
                    'flag_url' => $country['flags']['png'] ?? ($country['flags']['svg'] ?? $fallbackFlagUrl),
                    'currencies' => $country['currencies'] ?? [],
                    'languages' => $country['languages'] ?? [],
                    'is_fallback' => false,
                ];
            },
            $fallbackDefault
        );
    }

    /**
     * Mengambil nilai tukar valuta asing real-time terhadap Base Currency dari ExchangeRate API.
     * Caching TTL: 4 Jam (14400 detik).
     *
     * @param string $baseCurrency
     * @return array
     */
    public function getExchangeRate(string $baseCurrency = 'USD'): array
    {
        $cacheKey = "exchange_rate_{$baseCurrency}";
        $fallbackDefault = [
            'base' => $baseCurrency,
            'rates' => [],
        ];

        return $this->fetchWithCache(
            $cacheKey,
            14400,
            function () use ($baseCurrency) {
                $response = Http::timeout(5)->get("https://open.er-api.com/v6/latest/{$baseCurrency}");

                if ($response->failed()) {
                    throw new \Exception("ExchangeRate API returned status code " . $response->status());
                }

                $data = $response->json();

                if (!isset($data['result']) || $data['result'] !== 'success') {
                    throw new \Exception("ExchangeRate API response status indicates failure.");
                }

                return [
                    'base' => $data['base_code'] ?? $baseCurrency,
                    'rates' => $data['rates'] ?? [],
                    'is_fallback' => false,
                ];
            },
            $fallbackDefault
        );
    }

    /**
     * Mengambil berita logistik, perkapalan, dan ekonomi spesifik negara dari GNews API.
     * Caching TTL: 1 Jam (3600 detik).
     *
     * @param string $countryName
     * @return array
     */
    public function getNewsData(string $countryName): array
    {
        $cacheKey = "news_" . Str::slug($countryName);
        $fallbackDefault = [
            'articles' => [],
        ];

        return $this->fetchWithCache(
            $cacheKey,
            3600,
            function () use ($countryName) {
                $apiKey = config('services.gnews.key') ?? env('GNEWS_API_KEY');

                if (!$apiKey) {
                    throw new \Exception("GNews API Key is missing. Configure 'GNEWS_API_KEY' in your .env file.");
                }

                // Query format: "Negara" AND (logistics OR shipping OR economy)
                $query = '"' . $countryName . '" AND (logistics OR shipping OR economy)';

                $response = Http::timeout(5)->get('https://gnews.io/api/v4/search', [
                    'q' => $query,
                    'lang' => 'en',
                    'token' => $apiKey,
                ]);

                if ($response->failed()) {
                    throw new \Exception("GNews API returned status code " . $response->status());
                }

                $data = $response->json();

                return [
                    'articles' => $data['articles'] ?? [],
                    'is_fallback' => false,
                ];
            },
            $fallbackDefault
        );
    }

    /**
     * Helper terpadu untuk menangani alur caching aktif dan stale-cache fallback.
     * Menghindari platform crash saat API eksternal mengalami gangguan.
     *
     * @param string $cacheKey
     * @param int $ttlSeconds
     * @param callable $apiCall
     * @param array $fallbackDefault
     * @return array
     */
    protected function fetchWithCache(string $cacheKey, int $ttlSeconds, callable $apiCall, array $fallbackDefault): array
    {
        // 1. Cek apakah terdapat Cache Aktif yang valid
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        try {
            // 2. Jika tidak ada cache aktif, panggil API eksternal
            $data = $apiCall();

            // 3. Simpan data yang sukses ke Cache Aktif & Cache Fallback jangka panjang (30 hari)
            Cache::put($cacheKey, $data, $ttlSeconds);
            Cache::put("{$cacheKey}_fallback", $data, now()->addDays(30));

            return $data;
        } catch (\Throwable $e) {
            // 4. Catat error ke file log
            Log::warning("API Request failed for key '{$cacheKey}': {$e->getMessage()}. Attempting stale cache fallback.");

            // 5. Coba kembalikan data dari Cache Fallback (stale cache) jika tersedia
            if (Cache::has("{$cacheKey}_fallback")) {
                $fallbackData = Cache::get("{$cacheKey}_fallback");
                if (is_array($fallbackData)) {
                    $fallbackData['is_fallback'] = true;
                    return $fallbackData;
                }
            }

            // 6. Jika tidak ada cache fallback, kembalikan array default dengan label is_fallback
            $fallbackDefault['is_fallback'] = true;
            return $fallbackDefault;
        }
    }
}
