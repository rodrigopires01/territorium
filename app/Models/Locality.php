<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Locality extends Model
{
    protected $fillable = [
        'locality',
        'municipality',
        'current_district',
        'latitude',
        'longitude',
    ];

    public function forais()
    {
        return $this->hasMany(Foral::class);
    }
}
