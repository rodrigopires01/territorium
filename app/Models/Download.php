<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    protected $table = 'history';

    protected $fillable = [
        'user_id',
        'resource_type',
        'search_filters',
        'ip_address',
    ];

    protected $casts = [
        'search_filters' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
