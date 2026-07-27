<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'iso_code',
        'iso2_code',
        'currency_code',
        'population',
        'gdp',
        'inflation',
    ];

    /**
     * Get the ports in the country.
     */
    public function ports()
    {
        return $this->hasMany(Port::class);
    }

    /**
     * Get the airports in the country.
     */
    public function airports()
    {
        return $this->hasMany(Airport::class);
    }

    /**
     * Get the risk scores calculated for the country.
     */
    public function riskScores()
    {
        return $this->hasMany(RiskScore::class);
    }

    /**
     * Get the news cached for the country.
     */
    public function newsCaches()
    {
        return $this->hasMany(NewsCache::class);
    }

    /**
     * Get the watchlists associated with the country.
     */
    public function watchlists()
    {
        return $this->hasMany(Watchlist::class);
    }

    /**
     * Get the users who watch this country (via watchlists).
     */
    public function watchers()
    {
        return $this->belongsToMany(User::class, 'watchlists');
    }
}
