<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Port extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'country_id',
        'world_port_index_id',
    ];

    /**
     * Get the country that owns the port.
     */
    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
