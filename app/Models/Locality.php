<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Locality extends Model
{
    protected $fillable = [
        'locality',
        'current_municipality',
        'current_district',
        'latitude',
        'longitude',
    ];

    public function forais()
    {
        return $this->belongsToMany(Foral::class, 'foral_locality')->withTimestamps();
    }
}
