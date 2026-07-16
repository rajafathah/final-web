<?php

namespace Database\Seeders;

use App\Models\NegativeWord;
use App\Models\PositiveWord;
use Illuminate\Database\Seeder;

class LexiconWordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kosakata Logistik & Ekonomi Sentimen Positif
        $positiveWords = [
            'growth',
            'increase',
            'profit',
            'stable',
            'improve',
            'recovery',
            'expansion',
            'surplus',
            'boost',
            'efficient',
            'secure',
            'progress',
            'success',
            'optimization',
            'reliable',
            'smooth',
            'safety',
            'upgrade',
            'opportunity',
            'alliance'
        ];

        // Kosakata Logistik & Ekonomi Sentimen Negatif
        $negativeWords = [
            'war',
            'crisis',
            'inflation',
            'delay',
            'disaster',
            'decrease',
            'decline',
            'deficit',
            'shortage',
            'bottleneck',
            'disruption',
            'recession',
            'conflict',
            'loss',
            'risk',
            'strike',
            'embargo',
            'tariff',
            'congestion',
            'failure'
        ];

        // Insert Positive Words
        foreach ($positiveWords as $word) {
            PositiveWord::firstOrCreate(['word' => $word]);
        }

        // Insert Negative Words
        foreach ($negativeWords as $word) {
            NegativeWord::firstOrCreate(['word' => $word]);
        }
    }
}
