<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Issuer extends Model
{
    protected $fillable = [
        'name',
        'type',
    ];

    public function forais()
    {
        return $this->belongsToMany(Foral::class, 'foral_issuer')->withTimestamps();
    }
}
