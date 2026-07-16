<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiskScore extends Model
{
    use HasFactory;

    /**
     * Indicates if the model should be terminally timestamped.
     * Since this table only uses 'calculated_at', we disable standard Eloquent timestamps.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'country_id',
        'weather_score',
        'inflation_score',
        'exchange_rate_score',
        'news_sentiment_score',
        'total_risk_score',
        'calculated_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'calculated_at' => 'datetime',
    ];

    /**
     * Get the country associated with the risk score.
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
