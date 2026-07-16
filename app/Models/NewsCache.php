<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsCache extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     * Since the migration created 'news_cache' (singular), we define it explicitly.
     *
     * @var string
     */
    protected $table = 'news_cache';

    /**
     * Indicates if the model should be timestamped.
     * Only uses 'published_at', so we disable default Eloquent timestamps.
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
        'title',
        'source',
        'url',
        'sentiment_score',
        'sentiment_label',
        'published_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'published_at' => 'datetime',
    ];

    /**
     * Get the country associated with the news cache.
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
